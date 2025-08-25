<?php
/**
 * Class AllinOneAccessibility
 *
 * @since 1.0.0
 */
class AllinOneAccessibility extends Module
{
    const DISPLAY_POSITION = 'AllinOneAccessibility_POSITION';
    const DISPLAY_LAYOUT = 'AllinOneAccessibility_LAYOUT';
    const DISPLAY_PALETTE_BANNER = 'AllinOneAccessibility_BANNER';
    const DISPLAY_PALETTE_BANNER_TEXT = 'AllinOneAccessibility_BANNERTXT';
    const DISPLAY_PALETTE_BUTTON = 'AllinOneAccessibility_BUTTON';
    const DISPLAY_PALETTE_BUTTON_TEXT = 'AllinOneAccessibility_BUTTONTXT';
    const DISPLAY_LEARN_MORE_LINK = 'AllinOneAccessibility_LEARNMORE';
    const DISPLAY_CUSTOM_TEXT = 'AllinOneAccessibility_CUSTOMTXT';
    const DISPLAY_MESSAGE_TEXT = 'AllinOneAccessibility_MESSAGETXT';
    const DISPLAY_DISMISS_TEXT = 'AllinOneAccessibility_DISMISSTXT';
    const DISPLAY_POLICY_LINK_TEXT = 'AllinOneAccessibility_POLICYTXT';

    /**
     * AllinOneAccessibility constructor.
     *
     * @since 1.0.0
     */
    public function __construct()
    {
        $this->name = 'allinoneaccessibility';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Skynet Technologies USA LLC';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('All in One Accessibility®');
        $this->description = $this->l('Quick Web Accessibility Implementation with All In One Accessibility!');
    }

    /**
     * Install this module
     *
     * @return bool Indicates whether this module has been successfully installed
     */
    public function install()
    {
        if (!parent::install()) {
            return false;
        }
        // Add admin tab (menu link)
        $tab = new Tab();
        $tab->class_name = 'AdminAllinOneAccessibility';
        $tab->id_parent = (int) Tab::getIdFromClassName('DEFAULT'); // you can use 'AdminParentModules' or 0 for top level
        $tab->module = $this->name;

        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = 'All in One Accessibility®';
        }
        // Use a valid icon available in Thirty Bees
        if (!$tab->add()) {
            return false;
        }

        $this->registerHook('displayHeader');

        return true;
    }

    public function uninstall()
    {
        $id_tab = (int) Tab::getIdFromClassName('AdminAllinOneAccessibility');
        if ($id_tab) {
            $tab = new Tab($id_tab);
            $tab->delete();
        }

        return parent::uninstall();
    }

    /**
     * @return string
     *
     * @since 1.0.0
     */
    public function getContent()
    {
        $this->postProcess();
        $this->context->controller->addCSS($this->_path.'views/css/style.css');
        $this->context->controller->addCSS($this->_path.'views/css/bootstrap.min.css', 'all');
        return $this->display(__FILE__, 'views/templates/admin/configure.tpl').$this->renderForm();

    }

    /**
     * @return string
     *
     * @since 1.0.0
     */
    public function renderForm()
    {

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $lang = new Language((int) Configuration::get('PS_LANG_DEFAULT'));
        $helper->default_form_language = $lang->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $this->fields_form = [];

        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitSettings';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars = [
            'fields_value' => $this->getConfigFieldsValues(),
            'languages'    => $this->context->controller->getLanguages(),
            'id_language'  => $this->context->language->id,
        ];

        return '';
    }

    /**
     * @return array
     *
     * @since 1.0.0
     */
    public function getConfigFieldsValues()
    {
        return [
            static::DISPLAY_POSITION            => (int) Configuration::get(static::DISPLAY_POSITION),
            static::DISPLAY_LAYOUT              => (int) Configuration::get(static::DISPLAY_LAYOUT),
            static::DISPLAY_PALETTE_BANNER      => Configuration::get(static::DISPLAY_PALETTE_BANNER),
            static::DISPLAY_PALETTE_BANNER_TEXT => Configuration::get(static::DISPLAY_PALETTE_BANNER_TEXT),
            static::DISPLAY_PALETTE_BUTTON      => Configuration::get(static::DISPLAY_PALETTE_BUTTON),
            static::DISPLAY_PALETTE_BUTTON_TEXT => Configuration::get(static::DISPLAY_PALETTE_BUTTON_TEXT),
            static::DISPLAY_LEARN_MORE_LINK     => Configuration::getInt(static::DISPLAY_LEARN_MORE_LINK),
            static::DISPLAY_MESSAGE_TEXT        => Configuration::getInt(static::DISPLAY_MESSAGE_TEXT),
            static::DISPLAY_DISMISS_TEXT        => Configuration::getInt(static::DISPLAY_DISMISS_TEXT),
            static::DISPLAY_POLICY_LINK_TEXT    => Configuration::getInt(static::DISPLAY_POLICY_LINK_TEXT)
        ];
    }

    /**
     * @return string
     *
     * @since 1.0.0
     */
    public function hookDisplayHeader()
    {
        $widgetSettings = $this->generateWidgetSettings();

        $this->context->smarty->assign(
            [
                'widgetSettings' => json_encode($widgetSettings),
            ]
        );

        return $this->display(__FILE__, 'views/templates/hooks/allinoneaccessibility.tpl');
    }

    /**
     * @return array
     *
     * @since 1.0.0
     */
    protected function generateWidgetSettings()
    {
        $widgetSettings = []
            + $this->getWidgetPosition()
            + $this->getWidgetLayout();

        $widgetSettings['palette'] = $this->getWidgetPalette();
        $widgetSettings['content'] = $this->getWidgetContent();

        if ((int) Configuration::get(static::DISPLAY_LAYOUT) !== 1 && (int) Configuration::get(static::DISPLAY_LAYOUT) !== 4) {
            switch ((int) Configuration::get(static::DISPLAY_LAYOUT)) {
                case 2:
                    $theme = 'edgeless';
                    break;
                default:
                    $theme = 'classic';
                    break;
            }

            $widgetSettings['theme'] = $theme;
        }

        return $widgetSettings;
    }

    /**
     * Process settings page
     *
     * @since 1.0.0
     */
    protected function postProcess()
    {
        if (Tools::isSubmit('submitSettings')) {
            $this->context->controller->confirmations[] = $this->l('Settings saved successfully');
        }
    }

    /**
     * @return array
     *
     * @since 1.0.0
     */
    protected function getWidgetPosition()
    {
        switch ((int) Configuration::get(static::DISPLAY_POSITION)) {
            case 2:
                return [
                    'position' => 'top',
                    'static'   => false,
                ];
            case 3:
                return [
                    'position' => 'top',
                    'static'   => true,
                ];
            case 4:
                return [
                    'position' => 'bottom-left',
                    'static'   => false,
                ];
            case 5:
                return [
                    'position' => 'bottom-right',
                    'static'   => false,
                ];
            default:
                return [
                    'position' => 'bottom',
                    'static'   => false,
                ];

        }
    }

    /**
     * @return array
     *
     * @since 1.0.0
     */
    protected function getWidgetLayout()
    {
        $layout = (int) Configuration::get(static::DISPLAY_LAYOUT);

        if ($layout === 1) {
            return [];
        }

        return [
            'theme' => $layout,
        ];
    }

    /**
     * @return array
     *
     * @since 1.0.0
     */
    protected function getWidgetPalette()
    {
        $palette = [];

        $palette['popup'] = [
            'background' => Configuration::get(static::DISPLAY_PALETTE_BANNER),
            'text'       => Configuration::get(static::DISPLAY_PALETTE_BANNER_TEXT),
        ];

        $palette['button'] = [
            'background' => Configuration::get(static::DISPLAY_PALETTE_BUTTON),
            'text'       => Configuration::get(static::DISPLAY_PALETTE_BUTTON_TEXT),
        ];

        if ((int) Configuration::get(static::DISPLAY_LAYOUT) === 4) {
            $palette['button']['background'] = Configuration::get(static::DISPLAY_PALETTE_BUTTON_TEXT);
            $palette['button']['text'] = Configuration::get(static::DISPLAY_PALETTE_BUTTON);
            $palette['button']['border'] = Configuration::get(static::DISPLAY_PALETTE_BUTTON);
        }

        return $palette;
    }

    /**
     * @param null|int $idLang
     *
     * @return array
     *
     * @since 1.0.0
     */
    protected function getWidgetContent($idLang = null): array
    {
        if (!$idLang) {
            $idLang = (int) Context::getContext()->language->id;
        }

        $content = [
            'message' => Configuration::get(static::DISPLAY_MESSAGE_TEXT, $idLang),
            'dismiss' => Configuration::get(static::DISPLAY_DISMISS_TEXT, $idLang),
            'link'    => Configuration::get(static::DISPLAY_POLICY_LINK_TEXT, $idLang),
        ];

        if (Configuration::get(static::DISPLAY_LEARN_MORE_LINK, $idLang)) {
            $content['href'] = Configuration::get(static::DISPLAY_LEARN_MORE_LINK, $idLang);
        }

        return $content;
    }
}
