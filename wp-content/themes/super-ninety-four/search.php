<?php
/**
 * Native WordPress search — hand off to Select Events (archives retired).
 */
$query = get_search_query();
$dest  = function_exists( 'snf_get_archive_retirement_destination' )
	? snf_get_archive_retirement_destination( 'events' )
	: home_url( '/' );

wp_safe_redirect(
	add_query_arg(
		array(
			'q' => $query,
		),
		$dest
	)
);
exit;
