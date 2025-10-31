<?php
require(__DIR__.'/../../config.php');

$id = required_param('id', PARAM_INT); // cmid
$cm = get_coursemodule_from_id('ucatest', $id, 0, false, MUST_EXIST);
$course = get_course($cm->course);
$context = context_module::instance($cm->id);

require_login($course, true, $cm);

$PAGE->set_url('/mod/ucatest/view.php', ['id' => $cm->id]);
$PAGE->set_title('UCATEST');
$PAGE->set_heading($course->fullname);

echo $OUTPUT->header();
echo $OUTPUT->box('¡Bienvenido a UCATEST! Aquí iremos mostrando puntos, rachas y recomendaciones.');
echo $OUTPUT->footer();
