<?php
if (!defined('_TB_VERSION_')) {
    exit;
}

/**
 * class AdminAllinOneAccessibilityController
 */
class AdminAllinOneAccessibilityController extends ModuleAdminController
{
    public function __construct()
    {
        $this->bootstrap = true;
        parent::__construct();
    }

    public function initContent()
    {
        parent::initContent();

        $this->context->smarty->assign([
            'module_dir' => $this->module->getPathUri(),
            'my_form'    => $this->module->renderForm(),
        ]);
        $this->context->controller->addCSS(
            $this->module->getPathUri().'views/css/style.css'
        );
        $this->context->controller->addCSS(
            $this->module->getPathUri().'views/css/bootstrap.min.css',
            'all'
        );
        // fetch template into content
        $this->content = $this->context->smarty->fetch(
            _PS_MODULE_DIR_.'allinoneaccessibility/views/templates/admin/configure.tpl'
        );

        // inject into controller template system
        $this->context->smarty->assign([
            'content' => $this->content,
        ]);
    }
}
