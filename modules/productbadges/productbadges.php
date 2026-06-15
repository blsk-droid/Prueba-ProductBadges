<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/classes/ProductBadge.php';

class ProductBadges extends Module
{
    public function __construct()
    {
        $this->name = 'productbadges';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Senior Backend Developer';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = array('min' => '1.7', 'max' => _PS_VERSION_);
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Product Badges');
        $this->description = $this->l('Create custom badges and assign them to your products.');
    }

    public function install()
    {
        include dirname(__FILE__) . '/sql/install.php';

        return parent::install() &&
            $this->registerHook('displayHeader') &&
            $this->registerHook('displayProductPriceBlock') &&
            $this->registerHook('displayAdminProductsExtra') &&
            $this->registerHook('actionProductUpdate') &&
            $this->installTab();
    }

    public function uninstall()
    {
        include dirname(__FILE__) . '/sql/uninstall.php';

        return parent::uninstall() &&
            Configuration::deleteByName('PRODUCTBADGES_MAX_LIMIT') &&
            $this->uninstallTab();
    }
    
    private function installTab()
    {
        $tabId = (int) Tab::getIdFromClassName('AdminProductBadges');
        if (!$tabId) {
            $tabId = null;
        }

        $tab = new Tab($tabId);
        $tab->active = 1;
        $tab->class_name = 'AdminProductBadges';
        $tab->name = array();
        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = 'Product Badges';
        }
        $tab->id_parent = (int) Tab::getIdFromClassName('AdminCatalog');
        $tab->module = $this->name;

        return $tab->save();
    }

    private function uninstallTab()
    {
        $tabId = (int) Tab::getIdFromClassName('AdminProductBadges');
        if ($tabId) {
            $tab = new Tab($tabId);
            return $tab->delete();
        }
        return true;
    }

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submitProductBadgesConfig')) {
            $limit = (int)Tools::getValue('PRODUCTBADGES_MAX_LIMIT');
            Configuration::updateValue('PRODUCTBADGES_MAX_LIMIT', $limit);
            $output .= $this->displayConfirmation($this->l('Settings updated.'));
        }

        return $output . $this->renderForm();
    }

    protected function renderForm()
    {
        $default_lang = (int)Configuration::get('PS_LANG_DEFAULT');

        $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Settings'),
                    'icon' => 'icon-cogs'
                ),
                'input' => array(
                    array(
                        'type' => 'text',
                        'label' => $this->l('Max badges per product'),
                        'name' => 'PRODUCTBADGES_MAX_LIMIT',
                        'desc' => $this->l('Maximum number of badges to display per product (0 for unlimited).'),
                    )
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                )
            ),
        );

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex.'&configure='.$this->name;
        $helper->default_form_language = $default_lang;
        $helper->allow_employee_form_lang = $default_lang;
        $helper->title = $this->displayName;
        $helper->show_toolbar = true;
        $helper->toolbar_scroll = true;
        $helper->submit_action = 'submitProductBadgesConfig';

        $helper->fields_value['PRODUCTBADGES_MAX_LIMIT'] = Configuration::get('PRODUCTBADGES_MAX_LIMIT');

        return $helper->generateForm(array($fields_form));
    }

    public function hookDisplayHeader()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/productbadges.css', 'all');
    }

    public function hookDisplayProductPriceBlock($params)
    {
        if (isset($params['type']) && $params['type'] == 'weight') {
            return '';
        }
        
        $id_product = (int)$params['product']['id_product'];
        $id_lang = (int)$this->context->language->id;
        $id_shop = (int)$this->context->shop->id;

        $badges = ProductBadge::getProductBadgesByProductId($id_product, $id_lang, $id_shop);
        
        $limit = (int)Configuration::get('PRODUCTBADGES_MAX_LIMIT');
        if ($limit > 0 && count($badges) > $limit) {
            $badges = array_slice($badges, 0, $limit);
        }

        if (empty($badges)) {
            return '';
        }

        $this->context->smarty->assign(array(
            'badges' => $badges,
        ));

        return $this->display(__FILE__, 'views/templates/hook/product_badges.tpl');
    }

    public function hookDisplayAdminProductsExtra($params)
    {
        $id_product = (int)$params['id_product'];
        
        // Eliminamos la lógica de guardado de aquí, esto solo debe renderizar la vista.
        
        $all_badges = Db::getInstance()->executeS('
            SELECT pb.id_productbadges, pbl.name 
            FROM `' . _DB_PREFIX_ . 'productbadges` pb
            LEFT JOIN `' . _DB_PREFIX_ . 'productbadges_lang` pbl ON (pb.id_productbadges = pbl.id_productbadges AND pbl.id_lang = ' . (int)$this->context->language->id . ')
            LEFT JOIN `' . _DB_PREFIX_ . 'productbadges_shop` pbs ON (pb.id_productbadges = pbs.id_productbadges AND pbs.id_shop = ' . (int)$this->context->shop->id . ')
            WHERE pb.active = 1
        ');
        
        $assigned_results = Db::getInstance()->executeS('SELECT id_productbadges FROM `' . _DB_PREFIX_ . 'productbadges_product` WHERE id_product = ' . (int)$id_product);
        $assigned = array();
        if ($assigned_results) {
            foreach ($assigned_results as $res) {
                $assigned[] = $res['id_productbadges'];
            }
        }

        $this->context->smarty->assign(array(
            'all_badges' => $all_badges,
            'assigned_badges' => $assigned,
        ));

        return $this->display(__FILE__, 'views/templates/hook/admin_product_extra.tpl');
    }

    public function hookActionProductUpdate($params)
    {
        $id_product = (int)$params['id_product'];
        
        // En PS 1.7 la ficha de producto guarda por AJAX (Symfony).
        // Interceptamos la petición POST para capturar nuestro array de checkboxes.
        if (isset($_POST['product_badges_assigned'])) {
            $assigned_badges = $_POST['product_badges_assigned'];
            
            Db::getInstance()->delete('productbadges_product', 'id_product = ' . (int)$id_product);
            
            if (!empty($assigned_badges) && is_array($assigned_badges)) {
                foreach ($assigned_badges as $id_badge) {
                    Db::getInstance()->insert('productbadges_product', array(
                        'id_productbadges' => (int)$id_badge,
                        'id_product' => (int)$id_product
                    ));
                }
            }
        } elseif (isset($_POST['form']['id_product'])) {
            // Si el form de Symfony se envía, pero no viene 
            // 'product_badges_assigned' en el POST, significa que el usuario desmarcó 
            // TODOS los checkboxes. Debemos vaciar la tabla para este producto.
            Db::getInstance()->delete('productbadges_product', 'id_product = ' . (int)$id_product);
        }
    }
}