<?php
require_once($CFG->dirroot.'/course/moodleform_mod.php');

class mod_ucatest_mod_form extends moodleform_mod {
    public function definition() {
        $mform = $this->_form;
        $mform->addElement('text', 'name', get_string('pluginname', 'mod_ucatest'));
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        // Ajustes simples de gamificación (placeholder):
        $mform->addElement('text', 'basepoints', 'Puntos por completar');
        $mform->setType('basepoints', PARAM_INT);
        $mform->setDefault('basepoints', 10);

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }
}
