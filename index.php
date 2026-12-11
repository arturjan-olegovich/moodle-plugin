<?php

require('../../config.php');

require_login();

$context = context_system::instance();

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/helloworld/index.php'));
$PAGE->set_title('Hello World');
$PAGE->set_heading('Мой первый плагин Moodle');

echo $OUTPUT->header();

echo html_writer::tag(
    'h2',
    'Привет, ' . fullname($USER) . '!'
);

echo html_writer::div(
    'Это мой первый PHP-плагин для Moodle.'
);

echo $OUTPUT->footer();