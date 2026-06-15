<?php

class ProductBadge extends ObjectModel
{
    public $id;
    public $id_productbadges;
    public $bg_color;
    public $text_color;
    public $position;
    public $active;
    public $name;

    public static $definition = array(
        'table' => 'productbadges',
        'primary' => 'id_productbadges',
        'multilang' => true,
        'multilang_shop' => true,
        'fields' => array(
            'bg_color' =>   array('type' => self::TYPE_STRING, 'validate' => 'isColor', 'required' => true, 'size' => 32),
            'text_color' => array('type' => self::TYPE_STRING, 'validate' => 'isColor', 'required' => true, 'size' => 32),
            'position' =>   array('type' => self::TYPE_STRING, 'validate' => 'isString', 'required' => true, 'size' => 32),
            'active' =>     array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => true),
            
            /* Lang fields */
            'name' =>       array('type' => self::TYPE_STRING, 'lang' => true, 'validate' => 'isString', 'required' => true, 'size' => 255),
        ),
    );

    public static function getProductBadgesByProductId($id_product, $id_lang, $id_shop)
    {
        $sql = 'SELECT pb.*, pbl.`name`
                FROM `' . _DB_PREFIX_ . 'productbadges` pb
                LEFT JOIN `' . _DB_PREFIX_ . 'productbadges_shop` pbs ON (pb.`id_productbadges` = pbs.`id_productbadges`)
                LEFT JOIN `' . _DB_PREFIX_ . 'productbadges_lang` pbl ON (pb.`id_productbadges` = pbl.`id_productbadges` AND pbl.`id_lang` = ' . (int)$id_lang . ' AND pbl.`id_shop` = ' . (int)$id_shop . ')
                INNER JOIN `' . _DB_PREFIX_ . 'productbadges_product` pbp ON (pb.`id_productbadges` = pbp.`id_productbadges`)
                WHERE pb.`active` = 1 AND pbs.`id_shop` = ' . (int)$id_shop . ' AND pbp.`id_product` = ' . (int)$id_product;
        
        return Db::getInstance()->executeS($sql);
    }
    
    public static function getProductIdsByBadgeId($id_productbadges)
    {
        $sql = 'SELECT `id_product` FROM `' . _DB_PREFIX_ . 'productbadges_product` WHERE `id_productbadges` = ' . (int)$id_productbadges;
        $result = Db::getInstance()->executeS($sql);
        $ids = array();
        if ($result) {
            foreach ($result as $row) {
                $ids[] = $row['id_product'];
            }
        }
        return $ids;
    }
    
    public function updateProductAssociations($products)
    {
        Db::getInstance()->delete('productbadges_product', 'id_productbadges = ' . (int)$this->id);
        if ($products && is_array($products)) {
            foreach ($products as $id_product) {
                Db::getInstance()->insert('productbadges_product', array(
                    'id_productbadges' => (int)$this->id,
                    'id_product' => (int)$id_product
                ));
            }
        }
    }
    
    public function delete()
    {
        Db::getInstance()->delete('productbadges_product', 'id_productbadges = ' . (int)$this->id);
        return parent::delete();
    }
}
