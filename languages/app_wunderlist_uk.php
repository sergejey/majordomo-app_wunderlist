<?php

$dictionary = array(
	'APP_WUNDERLIST_TOKEN' => 'Токен:',
	'APP_WUNDERLIST_GET_TOKEN' => 'Отримати токен',
	'APP_WUNDERLIST_ADVANCED_USAGE' => 'Розширене використання',
	'APP_WUNDERLIST_HELP_UPDATE' => 'Використовуйте наведений код для автоматичного оновлення даних:',
	'APP_WUNDERLIST_HELP_READ_TODAY' => 'Читання завдань на сьогодні (приклад для користувача "User1"):',
	'APP_WUNDERLIST_HELP_READ_LIST' => 'Читання завдань вказаного списку (список "Work" користувача "User1"):',
	'APP_WUNDERLIST_HELP_ADD_TASK' => 'Додати завдання:',
	'APP_WUNDERLIST_HELP_COMMENT_LIST' => '// до списку "Work"',
	'APP_WUNDERLIST_HELP_COMMENT_USER' => '// для вказаного користувача',
	'APP_WUNDERLIST_HELP_COMMENT_DUE' => '// термін — завтра',
	'APP_WUNDERLIST_HELP_HTTP_REQUEST' => 'HTTP-запит:',
	'APP_WUNDERLIST_HELP_SET_COMPLETE' => 'Позначити виконаним:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
