<?php
class ActivityReport extends Model {
    protected $table = 'activity_reports';
    
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return parent::create($data);
    }
    
    public function getWeeklyReports($startDate = null, $endDate = null) {
        $reports = $this->all();
        
        if ($startDate && $endDate) {
            $reports = array_filter($reports, function($report) use ($startDate, $endDate) {
                $reportDate = strtotime($report['fecha']);
                return $reportDate >= strtotime($startDate) && $reportDate <= strtotime($endDate);
            });
        }
        
        return $reports;
    }
}
?>
