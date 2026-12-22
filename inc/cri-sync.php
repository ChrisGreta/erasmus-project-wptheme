<?php
/**
 * Synchronisation des projets depuis l’API du site CRI.
 *
 * @package ErasmusProjectUniversal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Identifiants des projets du CRI retenus pour le portfolio.
 *
 * @return int[]
 */
function epc_cri_allowed_project_ids() {
	$ids = array( 1000, 1176, 805, 1061, 1186, 983, 1096, 1219, 1120, 1005, 1092, 1135, 985, 1180, 1165, 1123, 981, 1122, 1187, 1196, 1093 );
	return array_values( array_unique( array_filter( array_map( 'absint', (array) apply_filters( 'epc_cri_sync_allowed_ids', $ids ) ) ) ) );
}

/**
 * Identifiants d’accès à l’API privée du site CRI.
 *
 * @return array
 */
function epc_cri_sync_get_auth() {
	$auth = get_option( 'epc_cri_sync_auth', array() );
	if ( ! is_array( $auth ) ) {
		$auth = array();
	}
	return array(
		'username' => isset( $auth['username'] ) ? (string) $auth['username'] : '',
		'password' => isset( $auth['password'] ) ? (string) $auth['password'] : '',
	);
}

/**
 * Indique si un identifiant et un mot de passe d’application sont enregistrés.
 *
 * @return bool
 */
function epc_cri_sync_has_auth() {
	$auth = epc_cri_sync_get_auth();
	return '' !== $auth['username'] && '' !== $auth['password'];
}

/**
 * Récupère les projets publiés sur le site CRI.
 *
 * @param bool $include_private Inclure les projets privés, brouillons et planifiés.
 * @return array|WP_Error
 */
function epc_cri_fetch_projects( $include_private = false ) {
	$base  = apply_filters( 'epc_cri_sync_api_base', 'https://new.conseil-recherche-innovation.net/wp-json/cri/v1/projets' );
	$items = array();
	$page  = 1;
	$pages = 1;
	$auth  = epc_cri_sync_get_auth();

	do {
		$query_args = array(
			'per_page' => 100,
			'page'     => $page,
		);
		$headers = array( 'Accept' => 'application/json' );
		if ( $include_private ) {
			$query_args['include_private'] = '1';
			if ( '' !== $auth['username'] && '' !== $auth['password'] ) {
				$headers['Authorization'] = 'Basic ' . base64_encode( $auth['username'] . ':' . $auth['password'] );
			}
		}

		$url      = apply_filters( 'epc_cri_sync_api_url', add_query_arg( $query_args, $base ), $include_private, $page );
		$response = wp_remote_get(
			$url,
			array(
				'timeout'     => 30,
				'redirection' => 3,
				'headers'     => $headers,
				'user-agent'  => 'Erasmus-Project-CRI/1.1; ' . home_url( '/' ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 401 === $code || 403 === $code ) {
			return new WP_Error( 'epc_cri_auth', sprintf( 'API CRI : accès refusé (%d). Vérifiez l’identifiant et le mot de passe d’application.', $code ) );
		}
		if ( $code < 200 || $code >= 300 ) {
			return new WP_Error( 'epc_cri_http', sprintf( 'API CRI : réponse HTTP %d.', $code ) );
		}

		$payload = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $payload ) || ! isset( $payload['items'] ) || ! is_array( $payload['items'] ) ) {
			return new WP_Error( 'epc_cri_json', 'Réponse JSON inattendue de l’API CRI.' );
		}

		foreach ( $payload['items'] as $item ) {
			if ( is_array( $item ) ) {
				$items[] = $item;
			}
		}
		$pages = isset( $payload['pages'] ) ? max( 1, (int) $payload['pages'] ) : 1;
		$page++;
	} while ( $page <= $pages && $page <= 20 );

	return $items;
}

/**
 * Télécharge le logo du projet et l’attribue comme image à la une.
 *
 * @param int    $post_id  Identifiant du projet WordPress.
 * @param string $logo_url URL du logo fournie par l’API.
 * @param string $title    Titre du projet.
 * @return string|WP_Error 'updated', 'skipped' ou erreur.
 */
function epc_cri_sync_project_logo( $post_id, $logo_url, $title ) {
	$logo_url = esc_url_raw( (string) $logo_url );
	if ( '' === $logo_url ) {
		return 'skipped';
	}

	$stored_url = (string) get_post_meta( $post_id, '_epc_cri_logo_url', true );
	$thumb_id   = (int) get_post_thumbnail_id( $post_id );
	if ( $thumb_id && $stored_url === $logo_url ) {
		if ( function_exists( 'update_field' ) ) {
			update_field( 'logo', $thumb_id, $post_id );
		}
		update_post_meta( $post_id, '_epc_logo', $thumb_id );
		return 'skipped';
	}

	if ( $thumb_id && '' === $stored_url ) {
		if ( function_exists( 'update_field' ) ) {
			update_field( 'logo', $thumb_id, $post_id );
		}
		update_post_meta( $post_id, '_epc_logo', $thumb_id );
		update_post_meta( $post_id, '_epc_cri_logo_url', $logo_url );
		return 'skipped';
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( $logo_url, 30 );
	if ( is_wp_error( $tmp ) ) {
		return $tmp;
	}

	$mime_map = array(
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/gif'  => 'gif',
		'image/webp' => 'webp',
	);
	$mime     = function_exists( 'wp_get_image_mime' ) ? wp_get_image_mime( $tmp ) : false;
	$ext      = $mime && isset( $mime_map[ $mime ] ) ? $mime_map[ $mime ] : strtolower( pathinfo( (string) wp_parse_url( $logo_url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
	if ( ! in_array( $ext, array( 'jpg', 'jpeg', 'png', 'gif', 'webp' ), true ) ) {
		$ext = 'jpg';
	}
	$path = (string) wp_parse_url( $logo_url, PHP_URL_PATH );
	$name = sanitize_file_name( wp_basename( $path ) );
	if ( '' === $name || ! preg_match( '/\.[a-z0-9]+$/i', $name ) ) {
		$name = 'cri-projet-' . (int) $post_id . '.' . $ext;
	}

	$file_array = array(
		'name'     => $name,
		'tmp_name' => $tmp,
	);
	$attachment_id = media_handle_sideload( $file_array, $post_id, $title );
	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp );
		return $attachment_id;
	}

	set_post_thumbnail( $post_id, $attachment_id );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $title );
	if ( function_exists( 'update_field' ) ) {
		update_field( 'logo', $attachment_id, $post_id );
	}
	update_post_meta( $post_id, '_epc_logo', $attachment_id );
	update_post_meta( $post_id, '_epc_cri_logo_url', $logo_url );
	return 'updated';
}

/**
 * Retrouve un projet déjà synchronisé.
 *
 * @param int    $source_id Identifiant du projet sur le site CRI.
 * @param string $slug      Slug du projet.
 * @return int
 */
function epc_cri_find_existing_project( $source_id, $slug ) {
	$existing = get_posts(
		array(
			'post_type'      => 'epc_project',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_epc_cri_project_id',
			'meta_value'     => (string) $source_id,
		)
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}
	if ( $slug ) {
		$by_path = get_page_by_path( $slug, OBJECT, 'epc_project' );
		if ( $by_path instanceof WP_Post ) {
			return (int) $by_path->ID;
		}
	}
	return 0;
}

/**
 * Enregistre le résultat de synchronisation pour l’écran d’administration.
 *
 * @param array $result Résultat.
 * @return void
 */
function epc_cri_store_sync_result( $result ) {
	set_transient( 'epc_cri_sync_result_' . get_current_user_id(), $result, 5 * MINUTE_IN_SECONDS );
	update_option( 'epc_cri_last_sync', $result, false );
}

/**
 * Enregistre l’identifiant et le mot de passe d’application.
 *
 * @return void
 */
function epc_cri_save_auth_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Vous n’avez pas les droits nécessaires.', 'erasmus-project-universal' ) );
	}
	check_admin_referer( 'epc_cri_sync_auth', 'epc_cri_sync_auth_nonce' );

	$existing = epc_cri_sync_get_auth();
	$username = isset( $_POST['epc_cri_username'] ) ? sanitize_user( wp_unslash( $_POST['epc_cri_username'] ), true ) : '';
	$raw_password = isset( $_POST['epc_cri_app_password'] ) ? (string) wp_unslash( $_POST['epc_cri_app_password'] ) : '';
	$password = trim( preg_replace( '/\s+/', '', $raw_password ) );

	if ( '' === $password && '' !== $existing['password'] ) {
		$password = $existing['password'];
	}

	if ( '' === $username || '' === $password ) {
		$notice = array( 'error', 'Identifiant WordPress et mot de passe d’application requis.' );
	} else {
		update_option(
			'epc_cri_sync_auth',
			array(
				'username' => $username,
				'password' => $password,
			),
			false
		);
		$notice = array( 'success', 'Accès API enregistré pour ' . $username . '.' );
	}

	set_transient( 'epc_cri_auth_notice_' . get_current_user_id(), $notice, 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'edit.php?post_type=epc_project&page=epc-cri-sync' ) );
	exit;
}
add_action( 'admin_post_epc_cri_save_auth', 'epc_cri_save_auth_handle' );

/**
 * Traite le bouton de synchronisation.
 *
 * @return void
 */
function epc_cri_sync_handle() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Vous n’avez pas les droits nécessaires.', 'erasmus-project-universal' ) );
	}
	check_admin_referer( 'epc_cri_sync', 'epc_cri_sync_nonce' );

	@set_time_limit( 180 );
	$include_private = ! empty( $_POST['epc_cri_include_private'] );
	$redirect        = admin_url( 'edit.php?post_type=epc_project&page=epc-cri-sync' );

	if ( $include_private && ! epc_cri_sync_has_auth() ) {
		epc_cri_store_sync_result(
			array(
				'time'  => time(),
				'stats' => array( 'created' => 0, 'updated' => 0, 'images' => 0, 'removed' => 0, 'errors' => array( 'Renseignez d’abord l’identifiant et le mot de passe d’application pour inclure les projets privés.' ) ),
			)
		);
		wp_safe_redirect( $redirect );
		exit;
	}

	$items = epc_cri_fetch_projects( $include_private );
	if ( is_wp_error( $items ) ) {
		epc_cri_store_sync_result(
			array(
				'time'  => time(),
				'stats' => array( 'created' => 0, 'updated' => 0, 'images' => 0, 'removed' => 0, 'errors' => array( $items->get_error_message() ) ),
			)
		);
		wp_safe_redirect( $redirect );
		exit;
	}

	$allowed_ids = epc_cri_allowed_project_ids();
	$items       = array_values(
		array_filter(
			$items,
			function ( $item ) use ( $allowed_ids, $include_private ) {
				if ( ! isset( $item['id'] ) ) {
					return false;
				}
				$status = isset( $item['post_status'] ) ? sanitize_key( (string) $item['post_status'] ) : 'publish';
				if ( 'publish' === $status ) {
					return in_array( (int) $item['id'], $allowed_ids, true );
				}
				return $include_private && in_array( $status, array( 'private', 'draft', 'pending', 'future' ), true );
			}
		)
	);

	if ( empty( $items ) ) {
		epc_cri_store_sync_result(
			array(
				'time'  => time(),
				'stats' => array( 'created' => 0, 'updated' => 0, 'images' => 0, 'removed' => 0, 'errors' => array( 'Aucun projet du CRI correspondant à la sélection n’a été trouvé dans l’API.' ) ),
			)
		);
		wp_safe_redirect( $redirect );
		exit;
	}

	$stats = array( 'created' => 0, 'updated' => 0, 'images' => 0, 'removed' => 0, 'errors' => array() );
	foreach ( $items as $item ) {
		$source_id = isset( $item['id'] ) ? absint( $item['id'] ) : 0;
		$title     = isset( $item['title'] ) ? sanitize_text_field( wp_specialchars_decode( wp_strip_all_tags( (string) $item['title'] ), ENT_QUOTES ) ) : '';
		if ( ! $source_id || '' === $title ) {
			continue;
		}

		$source_status = isset( $item['post_status'] ) ? sanitize_key( (string) $item['post_status'] ) : 'publish';
		$target_status = 'publish';
		if ( 'private' === $source_status ) {
			$target_status = 'private';
		} elseif ( in_array( $source_status, array( 'draft', 'pending' ), true ) ) {
			$target_status = 'draft';
		} elseif ( 'future' === $source_status ) {
			$target_status = 'private';
		}

		$slug        = isset( $item['slug'] ) ? sanitize_title( (string) $item['slug'] ) : sanitize_title( $title );
		$description = isset( $item['description'] ) ? wp_kses_post( (string) $item['description'] ) : '';
		$excerpt     = isset( $item['excerpt'] ) && '' !== trim( (string) $item['excerpt'] ) ? (string) $item['excerpt'] : $description;
		$website     = isset( $item['siteweb'] ) && '' !== (string) $item['siteweb'] ? (string) $item['siteweb'] : ( isset( $item['site_web'] ) ? (string) $item['site_web'] : '' );
		$website     = esc_url_raw( $website );
		$source_url  = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
		$hosted      = in_array( $source_id, $allowed_ids, true );

		$post_id = epc_cri_find_existing_project( $source_id, $slug );

		$postarr = array(
			'post_type'    => 'epc_project',
			'post_title'   => $title,
			'post_content' => $description,
			'post_excerpt' => sanitize_textarea_field( wp_strip_all_tags( $excerpt ) ),
			'post_status'  => $target_status,
		);
		if ( $post_id ) {
			$postarr['ID'] = $post_id;
			$result        = wp_update_post( $postarr, true );
			if ( is_wp_error( $result ) ) {
				$stats['errors'][] = $title . ' : ' . $result->get_error_message();
				continue;
			}
			$stats['updated']++;
		} else {
			$postarr['post_name'] = $slug;
			$post_id              = wp_insert_post( $postarr, true );
			if ( is_wp_error( $post_id ) ) {
				$stats['errors'][] = $title . ' : ' . $post_id->get_error_message();
				continue;
			}
			$stats['created']++;
		}

		update_post_meta( $post_id, '_epc_cri_project_id', $source_id );
		update_post_meta( $post_id, '_epc_cri_source_url', $source_url );
		update_post_meta( $post_id, '_epc_cri_post_status', $source_status );
		update_post_meta( $post_id, '_epc_cri_heberge_cri', $hosted ? '1' : '0' );
		if ( $website ) {
			if ( function_exists( 'update_field' ) ) {
				update_field( 'website', $website, $post_id );
			}
			update_post_meta( $post_id, '_epc_website', $website );
		}

		if ( ! empty( $item['logo'] ) ) {
			$logo_result = epc_cri_sync_project_logo( $post_id, (string) $item['logo'], $title );
			if ( is_wp_error( $logo_result ) ) {
				$stats['errors'][] = $title . ' (logo) : ' . $logo_result->get_error_message();
			} elseif ( 'updated' === $logo_result ) {
				$stats['images']++;
			}
		}
	}

	$synced = get_posts(
		array(
			'post_type'      => 'epc_project',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_epc_cri_project_id',
		)
	);
	foreach ( $synced as $synced_id ) {
		$source_id    = (int) get_post_meta( $synced_id, '_epc_cri_project_id', true );
		$local_status = get_post_status( $synced_id );
		$keep         = in_array( $source_id, $allowed_ids, true ) || in_array( $local_status, array( 'private', 'draft', 'pending', 'future' ), true );
		if ( ! $keep && wp_trash_post( $synced_id ) ) {
			$stats['removed']++;
		}
	}

	epc_cri_store_sync_result(
		array(
			'time'  => time(),
			'stats' => $stats,
		)
	);
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_epc_cri_sync', 'epc_cri_sync_handle' );

/**
 * Ajoute l’écran sous le menu Projects.
 *
 * @return void
 */
function epc_cri_sync_admin_menu() {
	add_submenu_page(
		'edit.php?post_type=epc_project',
		__( 'Synchronisation CRI', 'erasmus-project-universal' ),
		__( 'Synchroniser depuis le CRI', 'erasmus-project-universal' ),
		'edit_posts',
		'epc-cri-sync',
		'epc_cri_sync_page'
	);
}
add_action( 'admin_menu', 'epc_cri_sync_admin_menu' );

/**
 * Affiche la page de synchronisation.
 *
 * @return void
 */
function epc_cri_sync_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$result      = get_transient( 'epc_cri_sync_result_' . get_current_user_id() );
	$auth_notice = get_transient( 'epc_cri_auth_notice_' . get_current_user_id() );
	$last        = get_option( 'epc_cri_last_sync' );
	$auth        = epc_cri_sync_get_auth();
	$has_auth    = epc_cri_sync_has_auth();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Synchronisation des projets CRI', 'erasmus-project-universal' ); ?></h1>
		<?php if ( is_array( $result ) && isset( $result['stats'] ) ) : ?>
			<?php delete_transient( 'epc_cri_sync_result_' . get_current_user_id() ); ?>
			<?php $stats = $result['stats']; ?>
			<div class="notice <?php echo empty( $stats['errors'] ) ? 'notice-success' : 'notice-warning'; ?> is-dismissible">
				<p><strong><?php echo esc_html__( 'Synchronisation terminée.', 'erasmus-project-universal' ); ?></strong>
				<?php echo esc_html( sprintf( '%d projet(s) créé(s), %d mis à jour, %d retiré(s), %d logo(s) importé(s).', (int) $stats['created'], (int) $stats['updated'], isset( $stats['removed'] ) ? (int) $stats['removed'] : 0, (int) $stats['images'] ) ); ?></p>
				<?php if ( ! empty( $stats['errors'] ) ) : ?>
					<ul><?php foreach ( $stats['errors'] as $error ) : ?><li><?php echo esc_html( $error ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( is_array( $auth_notice ) ) : ?>
			<?php delete_transient( 'epc_cri_auth_notice_' . get_current_user_id() ); ?>
			<div class="notice <?php echo 'success' === $auth_notice[0] ? 'notice-success' : 'notice-error'; ?> is-dismissible"><p><?php echo esc_html( (string) $auth_notice[1] ); ?></p></div>
		<?php endif; ?>

		<p><?php echo esc_html__( 'Ce bouton importe les 21 projets du CRI retenus pour le portfolio. Si l’accès API privée est configuré, les projets privés, brouillons ou planifiés du CRI sont aussi importés — avec le statut privé ou brouillon côté Erasmus — et leur logo comme image à la une.', 'erasmus-project-universal' ); ?></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="epc_cri_sync">
			<?php wp_nonce_field( 'epc_cri_sync', 'epc_cri_sync_nonce' ); ?>
			<?php if ( $has_auth ) : ?>
				<p>
					<label>
						<input type="checkbox" name="epc_cri_include_private" value="1" checked>
						<?php echo esc_html__( 'Inclure aussi les projets privés et brouillons du CRI', 'erasmus-project-universal' ); ?>
					</label>
				</p>
			<?php endif; ?>
			<p>
				<button type="submit" class="button button-primary"><?php echo esc_html__( 'Synchroniser les projets depuis le CRI', 'erasmus-project-universal' ); ?></button>
			</p>
		</form>

		<?php if ( is_array( $last ) && ! empty( $last['time'] ) ) : ?>
			<p><?php echo esc_html( 'Dernière synchronisation : ' . wp_date( 'd/m/Y H:i', (int) $last['time'] ) ); ?></p>
		<?php endif; ?>

		<?php if ( current_user_can( 'manage_options' ) ) : ?>
			<hr>
			<h2><?php echo esc_html__( 'Accès API privée du site CRI', 'erasmus-project-universal' ); ?></h2>
			<p><?php echo esc_html__( 'Dans l’administration du site CRI, créez un mot de passe d’application dans Users → Profile → Application Passwords, puis renseignez-le ici. Il n’est jamais affiché après enregistrement.', 'erasmus-project-universal' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="epc_cri_save_auth">
				<?php wp_nonce_field( 'epc_cri_sync_auth', 'epc_cri_sync_auth_nonce' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="epc_cri_username"><?php echo esc_html__( 'Identifiant WordPress', 'erasmus-project-universal' ); ?></label></th>
						<td><input type="text" class="regular-text" id="epc_cri_username" name="epc_cri_username" value="<?php echo esc_attr( $auth['username'] ); ?>" autocomplete="username"></td>
					</tr>
					<tr>
						<th scope="row"><label for="epc_cri_app_password"><?php echo esc_html__( 'Mot de passe d’application', 'erasmus-project-universal' ); ?></label></th>
						<td>
							<input type="password" class="regular-text" id="epc_cri_app_password" name="epc_cri_app_password" value="" autocomplete="new-password" placeholder="<?php echo $has_auth ? esc_attr__( 'Mot de passe enregistré (laisser vide pour le conserver)', 'erasmus-project-universal' ) : ''; ?>">
							<?php if ( $has_auth ) : ?><p class="description"><?php echo esc_html( 'Accès configuré pour ' . $auth['username'] . '.' ); ?></p><?php endif; ?>
						</td>
					</tr>
				</table>
				<p><button type="submit" class="button"><?php echo esc_html__( 'Enregistrer l’accès API', 'erasmus-project-universal' ); ?></button></p>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Colonne vignette dans la liste Projects.
 *
 * @param array $columns Colonnes.
 * @return array
 */
function epc_cri_project_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['epc_project_logo'] = __( 'Logo', 'erasmus-project-universal' );
		}
	}
	return $out;
}
add_filter( 'manage_epc_project_posts_columns', 'epc_cri_project_columns' );

/**
 * Contenu de la colonne vignette.
 *
 * @param string $column  Colonne.
 * @param int    $post_id Identifiant du projet.
 * @return void
 */
function epc_cri_project_column_content( $column, $post_id ) {
	if ( 'epc_project_logo' !== $column ) {
		return;
	}
	$thumb_id = (int) get_post_thumbnail_id( $post_id );
	if ( ! $thumb_id && function_exists( 'epc_get_content_value' ) ) {
		$logo = epc_get_content_value( $post_id, 'logo', 'logo' );
		if ( is_array( $logo ) && isset( $logo['ID'] ) ) {
			$logo = $logo['ID'];
		}
		$thumb_id = absint( $logo );
	}
	if ( $thumb_id ) {
		echo wp_get_attachment_image(
			$thumb_id,
			'thumbnail',
			false,
			array(
				'style' => 'width:52px;height:52px;object-fit:contain;background:#fff;border:1px solid #dcdcde;padding:2px;border-radius:4px;',
			)
		);
	} else {
		echo '—';
	}
}
add_action( 'manage_epc_project_posts_custom_column', 'epc_cri_project_column_content', 10, 2 );
