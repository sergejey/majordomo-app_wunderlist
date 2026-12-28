<?php

$dictionary = array(
	'APP_WUNDERLIST_TOKEN' => 'Token:',
	'APP_WUNDERLIST_GET_TOKEN' => 'Get token',
	'APP_WUNDERLIST_ADVANCED_USAGE' => 'Advanced usage',
	'APP_WUNDERLIST_HELP_UPDATE' => 'Use following code to update data automatically:',
	'APP_WUNDERLIST_HELP_READ_TODAY' => 'Read tasks for today (example for user "User1"):',
	'APP_WUNDERLIST_HELP_READ_LIST' => 'Read tasks for the specified list (list "Work" for user "User1"):',
	'APP_WUNDERLIST_HELP_ADD_TASK' => 'Add task:',
	'APP_WUNDERLIST_HELP_COMMENT_LIST' => '// to the list "Work"',
	'APP_WUNDERLIST_HELP_COMMENT_USER' => '// for the specific user',
	'APP_WUNDERLIST_HELP_COMMENT_DUE' => '// due tomorrow',
	'APP_WUNDERLIST_HELP_HTTP_REQUEST' => 'HTTP request:',
	'APP_WUNDERLIST_HELP_SET_COMPLETE' => 'Set as complete:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
