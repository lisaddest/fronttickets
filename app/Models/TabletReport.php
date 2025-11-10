<?php
class TabletReport extends Model {
    protected $table = 'tablet_reports';
    
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return parent::create($data);
    }
    
    public function getByInventoryNumber($number) {
        return $this->where(['numero_inventario' => $number]);
    }
}
?>
