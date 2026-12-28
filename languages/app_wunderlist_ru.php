<?php

$dictionary = array(
	'APP_WUNDERLIST_TOKEN' => 'Токен:',
	'APP_WUNDERLIST_GET_TOKEN' => 'Получить токен',
	'APP_WUNDERLIST_ADVANCED_USAGE' => 'Расширенное использование',
	'APP_WUNDERLIST_HELP_UPDATE' => 'Используйте следующий код для автоматического обновления данных:',
	'APP_WUNDERLIST_HELP_READ_TODAY' => 'Чтение задач на сегодня (пример для пользователя "User1"):',
	'APP_WUNDERLIST_HELP_READ_LIST' => 'Чтение задач указанного списка (список "Work" пользователя "User1"):',
	'APP_WUNDERLIST_HELP_ADD_TASK' => 'Добавить задачу:',
	'APP_WUNDERLIST_HELP_COMMENT_LIST' => '// в список "Work"',
	'APP_WUNDERLIST_HELP_COMMENT_USER' => '// для указанного пользователя',
	'APP_WUNDERLIST_HELP_COMMENT_DUE' => '// срок — завтра',
	'APP_WUNDERLIST_HELP_HTTP_REQUEST' => 'HTTP-запрос:',
	'APP_WUNDERLIST_HELP_SET_COMPLETE' => 'Отметить выполненной:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
