<?php
/**
 * Boilerplate for IndexController in Plesk Extension
 */
class IndexController extends pm_Controller_Action
{
    public function indexAction()
    {
        $this->view->pageTitle = 'NICPOINT.BA Registrar';
        // Logic to fetch registered domains or show registration form
    }

    public function settingsAction()
    {
        $form = new pm_Form_Simple();
        $form->addElement('text', 'username', [
            'label' => 'NICPOINT Username',
            'value' => pm_Settings::get('username'),
            'required' => true,
        ]);
        $form->addElement('password', 'password', [
            'label' => 'NICPOINT Password',
            'value' => pm_Settings::get('password'),
            'required' => true,
        ]);
        $form->addElement('checkbox', 'test_mode', [
            'label' => 'Test Mode (Sandbox)',
            'value' => pm_Settings::get('test_mode'),
            'description' => 'If enabled, the extension will connect to apitest.nicpoint.ba',
        ]);
        $form->addControlButtons(['cancelLink' => pm_Context::getBaseUrl()]);

        if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
            pm_Settings::set('username', $form->getValue('username'));
            pm_Settings::set('password', $form->getValue('password'));
            pm_Settings::set('test_mode', $form->getValue('test_mode'));
            $this->_status->addInfo('Settings saved successfully.');
            $this->_helper->json(['redirect' => pm_Context::getBaseUrl()]);
        }

        $this->view->form = $form;
    }
}
