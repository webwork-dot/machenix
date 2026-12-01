<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model{    
    
    // get table count
    public function get_count($table){

        return $this->db->count_all($table);
    }

    public function get_access_by_id($id){
        // $ci =& get_instance();
        $user_id = $this->session->userdata('super_user_id');
        if($user_id == 4) {
            return true;
        } else {
            $access_id = $this->session->userdata('super_type_id');
            $access_row = $this->db->get_where('access', ['id' => $access_id]);
            if($access_row->num_rows() > 0){
                $access_row = $access_row->row_array();
                $access_array = explode(',', $access_row['access_id']);
                if(in_array($id, $access_array)){
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }
    }

    // get id by slug
    public function getIdBySlug($where,$table){
        $this->db->select('id');
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        $row=$query->result();
        return $row[0]->id;
    }

    public function getRowByIdArr($table,$field,$where) {
        $this->db->select($field);
        $this->db->where($where);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row_array();
         return $sql;
        }
        else{
         return '';
        }
    }

    public function getMaxId($table,$where=''){
        if($where==''){
            $this->db->select_max('id');
            $this->db->from($table);
            $query = $this->db->get();
            $row=$query->result();
            return $row[0]->id; 
        }
        else{
            $this->db->select_max('id');
            $this->db->from($table);
            $this->db->where($where);
            $query = $this->db->get();
            $row=$query->result();
            return $row[0]->id; 
        }
        
    }

    // get table count
    public function get_count_by_ids($where,$table){
        $this->db->from($table);
        $this->db->where($where);
        return $num_rows = $this->db->count_all_results();
    }


    //-- insert function
	public function insert($data,$table){
        $this->db->insert($table,$data);        
        return $this->db->insert_id();
    }

    //-- edit function
    function edit_option($action, $id, $table){
        $this->db->where('id',$id);
        $this->db->update($table,$action);
        return;
    } 

    //-- update function
    function update($action, $id, $table){
        $this->db->where('id',$id);
        $this->db->update($table,$action);
        return true;
    }  
    


    // update by multiple ids
    function updateByids($data, $ids, $table){
        $this->db->where($ids);
        $this->db->update($table,$data);
        return true;
    } 

    // update by in Operator
    function updateByIn($data, $ids, $table){
        $this->db->where_in('id', $ids);
        $this->db->update($table,$data);
        // echo $this->db->last_query();
        return true;
    } 

    //-- delete function
    function delete($id,$table){
        $this->db->delete($table, array('id' => $id));
        return true;
    }

    //-- delete by ids
    function deleteByids($where,$table){
        $this->db->delete($table, $where);
        return true;
    }

    //-- select function
    function select($table,$sort='ASC'){
        $this->db->select('*');
        $this->db->from($table);
        $this->db->order_by('id',$sort);
        $query = $this->db->get();
        $row=$query->result();  
        return $row;
    }

    //-- select function
    function selectWhere($table,$where,$sort='ASC',$sort_by='id'){
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where);
        $this->db->order_by($sort_by,$sort);
        $query = $this->db->get();
        $row=$query->result();  
        return $row;
    }

    //-- select by id
    function selectByorderId($id,$table){

        $this->db->select();
        $this->db->from($table);
        $this->db->where('order_unique_id', $id);
        $query = $this->db->get();
        $row=$query->result();
        if(!empty($row))
            return $row[0];
        else
            return false;
    }
    
    
    function selectByid($id,$table){

        $this->db->select();
        $this->db->from($table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        $row=$query->result();
        if(!empty($row))
            return $row[0];
        else
            return false;
    }

    // select by in operator
    function selectByidsIN($ids,$table, $limit='', $start='', $brands='',$order_by=''){
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where_in('status', '1');
        $this->db->where_in('id', $ids);
        if($brands!=''){
            $ids=explode(',', $brands);
            $this->db->where_in('brand_id', $ids);
        }
        if($limit!=0 OR $limit!=''){
          $this->db->limit($limit, $start);
        }
        
        $query = $this->db->get();

        // echo $this->db->last_query();

        return $row=$query->result();
    }

    // select by in operator
    function selectByidsINWhere($ids,$table, $limit='', $start=''){
        $this->db->select('*');
        $this->db->from($table);
        if($limit!=0){
          $this->db->limit($limit, $start);
        }
        $query = $this->db->get();
        
        // echo $this->db->last_query();

        return $row=$query->result();
    }

     //-- select by id with parametes
    function selectByidParam($id,$table,$param){
        $this->db->select();
        $this->db->from($table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        $row=$query->result();
        return $row[0]->$param ?? '';
    }

    //-- select by ids with parametes
    function selectByidsParam($ids,$table,$param){
        $this->db->select();
        $this->db->from($table);
        $this->db->where($ids);
        $query = $this->db->get();
        $row=$query->result();
        if($row)
            return $row[0]->$param;
        else
            return '';
        
    }

    //-- select by ids
    function selectByids($ids,$table,$sort_by='',$sort='DESC'){
        $this->db->select();
        $this->db->from($table);
        $this->db->where($ids);
        if($sort_by!=''){
            $this->db->order_by($sort_by,$sort);
        }
        $query = $this->db->get();
        $query = $query->result(); 

        // echo $this->db->last_query();

        return $query;
    } 

    
  public function get_state_name($id)
    {
        $this->db->where('states.id', $id);
        $query = $this->db->get('states');
        $sql=$query->row();
        return $sql->name;
    }
    
    public function get_city_name($id)
    {
        $this->db->where('cities.id', $id);
        $query = $this->db->get('cities');
        $sql= $query->row();
        return $sql->name;
    }

    public function state_list()
    {
        $query = $this->db->query("SELECT * FROM states WHERE id='1568' order by name");
        $count = $query->num_rows();
        $data  = array();
        foreach ($query->result_array() as $row) {
            $id   = $row['id'];
            $name = $row['name'];
            
            $resultpost[] = array(
                "id" => $id,
                "name" => $name
            );
        }
 
        return $resultpost;
    }
    
    public function city_list($state_id='1568')    {
        $query = $this->db->query("SELECT * FROM cities WHERE state_id='$state_id' AND id='17423' order by name");
        $count = $query->num_rows();
        $data  = array();
        foreach ($query->result_array() as $row) {
            $id   = $row['id'];
            $name = $row['name'];
            
            $resultpost[] = array(
                "id" => $id,
                "name" => $name
            );
        }
 
        return $resultpost;
    }
    
    
    //Unique Code Starts
      //Unique Code Starts
    public function unique_code_manager(){	
		$unique_code = $this->generateuniquecode();
		$check_inv_exist = $this->db->query("SELECT unique_code FROM `patient_orders` WHERE unique_code='$unique_code' LIMIT 1");
        if ($check_inv_exist->num_rows() == 0) {
            return $unique_code;
        } 
        else {
		    $unique_code_new = $this->generateuniquecode();
            $count = $this->db->query("SELECT unique_code FROM `patient_orders` WHERE unique_code='$unique_code_new' LIMIT 1");

            if ($count > 0) {
                // if new_invoice_id already exists
                $this->unique_code_manager($unique_code_new);
            } else {   
                return $unique_code_new;
            }
        }
    }
     
     public function candidate_unique_code_manager(){	
		$unique_code = $this->generateuniquecode();
		$check_inv_exist = $this->db->query("SELECT unique_code FROM `candidate` WHERE unique_code='$unique_code' LIMIT 1");
        if ($check_inv_exist->num_rows() == 0) {
            return $unique_code;
        } 
        else {
		    $unique_code_new = $this->generateuniquecode();
            $count = $this->db->query("SELECT unique_code FROM `candidate` WHERE unique_code='$unique_code_new' LIMIT 1");

            if ($count > 0) {
                // if new_invoice_id already exists
                $this->candidate_unique_code_manager($unique_code_new);
            } else {   
                return $unique_code_new;
            }
        }
    }


    public function generateuniquecode($digits = 8){
        $i = 0; //counter
        $pin = ""; 
        while($i < $digits){
            $pin .= mt_rand(1, 9);
            $i++;
        }
        return $pin;
    }
    
      
    public function getNameById($table,$field,$id) {
        $this->db->select($field);
        $this->db->where('id', $id);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql->$field;
        }
        else{
         return '';
        }
    } 

    public function getNameByIdArr($table,$field,$where) {
        $this->db->select($field);
        $this->db->where($where);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql->$field;
        }
        else{
         return '';
        }
    }    
    
    public function getSingleById($table,$field,$id) {
        $this->db->select($field);
        $this->db->where('id', $id);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql;
        }
        else{
         return array();
        }
    }
     

    
    public function getBulkNameIds($table,$field,$id) {
        $query = $this->db->query("SELECT $field FROM $table WHERE FIND_IN_SET(id, '$id')");
         $data  = array();
        foreach ($query->result_array() as $key => $row) {
            $name = $row[$field];
            $data[$key] = $name;
        }
       $new_data=implode(",",$data);
       return $new_data;
    }
   //Unique Code Ends 
   
 
 
    public function get_staff_access_by_id($access_code) {
        $access_id = '';
        $page_name = array();
        $resultdata = array();
        $access_id = explode(',',$access_code);
        foreach($access_id as $acc_id){
            $acc_name = $this->db->query("SELECT page_name FROM `oc_access_list` WHERE id='$acc_id' limit 1")->row_array();
                    
            if( strpos($acc_name['page_name'], ',') !== false ) {
               $page_arr=explode(",",$acc_name['page_name']);
               foreach($page_arr as $page){
                $page_name [] = $page;
               }
            }
            
            else{
             $page_name [] = $acc_name['page_name'];
            }
        }
        
        $resultdata = array(
            "access_id" => $access_id,
            "page_name" => $page_name,
        );
        return $resultdata;
    }
    
    
    
     public function getRowById($table,$field,$where) {
        $this->db->select($field);
        $this->db->where($where);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->row_array();
         return $sql;
        }
        else{
         return '';
        }
    }  
    
    public function getResultById($table,$field,$where) {
        $this->db->select($field);
        $this->db->where($where);
        $query = $this->db->get($table);
        if($query->num_rows()>0){
         $sql= $query->result_array();
         return $sql;
        }
        else{
         return '';
        }
    }
    
    public function getCountsById($table,$where) {
        $this->db->select('id');
        $this->db->where($where);
        $query = $this->db->get($table);
        return $query->num_rows();
    }
	
    function get_state_code($state){
        $this->db->select('code');
        $this->db->from('state_list');
        $this->db->where('state', trim($state));
        $query = $this->db->get();
        if($query->num_rows()>0){
         $code= $query->row()->code;
         return $code;
        }
        else{
         return '';
       }
    }

    /*CRM-BILL STARTS*/ 
           
	
	 public function add_hr_logs($logs){
		$data=array();
        $data['parent_id']     = $logs['parent_id'];
        $data['parent_table']  = $logs['parent_table'];
        $data['json_data']     = $logs['json_data'];
        $data['action']        = $logs['action'];
        $data['user_id']       = $this->session->userdata('super_user_id');
        $data['user_name']     = $this->session->userdata('super_name');
        $data['role_id']       = $this->session->userdata('super_role_id');
        $data['created_date']  = date('Y-m-d H:i:s');
        $this->db->insert('hr_log', $data);  
    }
	
	
	 public function get_leaves(){
        $added_by = $this->session->userdata('super_user_id');
        $params['draw'] = $_REQUEST['draw'];
        $start = $_REQUEST['start'];
        $length = $_REQUEST['length'];

        $search_value = $_REQUEST['search']['value'];
        $data= array(); 
        $sql_filter="";
       	$filter_data['date_range']  = $_REQUEST['date_range'];
        $filter_data['keywords']    = $_REQUEST['keywords'];
        
        if(isset($filter_data['date_range']) && $filter_data['date_range']!="") :
         $order_date=explode(' - ',$filter_data['date_range']);
          $from =  date('Y-m-d',strtotime($order_date[0])); 
          $to =  ($order_date[1]==NULL ? $from:date('Y-m-d',strtotime($order_date[1]))); 
          $sql_filter .=" AND (DATE(pure_date) BETWEEN '$from' AND '$to')"; 
        endif;  
        
        if (isset($filter_data['keywords']) && $filter_data['keywords'] != ""):
            $keyword        = $filter_data['keywords'];
            $sql_filter .= " AND (name like '%" . $keyword . "%'
            OR phone like '%" . $keyword . "%'
            OR email like '%" . $keyword . "%'
            OR state_name like '%" . $keyword . "%'
            OR city_name like '%" . $keyword . "%')";
        endif;
        

		$total_count = $this->db->query("SELECT id FROM candidate WHERE is_pure='1' AND is_doc='1' $sql_filter ORDER BY id desc")->num_rows();
   
        $query = $this->db->query("SELECT id,name,phone,email,state_name,city_name,pure_date FROM candidate WHERE is_pure='1' AND is_doc='1' $sql_filter ORDER BY DATE(pure_date) DESC LIMIT $start, $length");
       
        if (!empty($query)) {
            foreach ($query->result_array() as $item) {
               $id=$item['id'];                
               $details_url=base_url().'hr_head/candidate-details/'.$id;
               $assign_salary_url=base_url().'hr_head/update-salary/'.$id;                
			  
			   $action ='<a href="'.$assign_salary_url.'" target="_blank" data-toggle="tooltip" title="Assign Salary"><button type="button" class="btn mr-1 mb-1 icon-btn-edit"><i class="fa fa-briefcase" aria-hidden="true"></i></button></a>';              
			   $action .='<a href="'.$details_url.'" data-toggle="tooltip" title="Details"><button type="button" class="btn mr-1 mb-1 icon-btn"><i class="fa fa-eye" aria-hidden="true"></i></button></a>';              
			   $action .='<a href="#" onclick="get_timeline_('.$id.');" data-toggle="tooltip" title="Timeline" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd"><button type="button" class="btn mr-1 mb-1 icon-btn">View Timeline</button></a>';
                
                $data[] = array(
                    "sr_no"         => ++$start,
                    "id"            => $item['id'],                   
                    "name"			=> $item['name'].' <br/>'. $item['phone'], 
					"email"         => $item['email'],      
				    "state"    		=> $item['state_name'],
                    "city"     		=> $item['city_name'],                 
                    "date"          => date("d M, Y h:i A", strtotime($item['pure_date'])),
                    "action"        => $action,
                );
            }
         }
   
        $json_data = array(
            "draw" => intval($params['draw']),
            "recordsTotal" => $total_count,
            "recordsFiltered" => $total_count,
            "data" => $data
        );
        echo json_encode($json_data);
    }
	
	 public function get_count_staff_stype($salary_type) {
        $this->db->select('id');
        $this->db->where('salary_type',$salary_type);
        $this->db->where('is_kyc',1);
        $query = $this->db->get('candidate');
        return $query->num_rows();
    }
		
	 public function get_count_unread_task() {
		$user_id=$this->session->userdata('super_user_id');
        $this->db->select('id');
		$this->db->where("FIND_IN_SET($user_id, assigned_to) > 0");
        $this->db->where('status','Unread');
        $query = $this->db->get('hr_task');
        return $query->num_rows();
    }
	    
    public function getUsedPaidLeave($emp_id,$year) { 
		$total_paid_leave_ = $this->db->query("SELECT IFNULL(SUM(paid_leave), 0) AS total_paid_leave FROM paid_leave_history WHERE emp_id='$emp_id' AND year='$year'")->row()->total_paid_leave;
        return $total_paid_leave_;
    }
	
	    
    public function check_common_duplication($action = "", $table="", $field="", $field_name = "", $user_id = ""){
        $duplicate_email_check = $this->db->select('id')->get_where($table, array(
           $field => $field_name,
        ));
        
        if ($action == 'on_create') {
            if ($duplicate_email_check->num_rows() > 0) {
                return false;
            } else {
                return true;
            }
        } elseif ($action == 'on_update') {
            if ($duplicate_email_check->num_rows() > 0) {
                if ($duplicate_email_check->row()->id == $user_id) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return true;
            }
        }
    }
	
   
     public function check_duplication($action = "", $table="", $field="", $field_name = "", $user_id = ""){
        $duplicate_email_check = $this->db->select('id')->get_where($table, array(
           $field => $field_name,
           'is_deleted' => 0,
        ));
        
        if ($action == 'on_create') {
            if ($duplicate_email_check->num_rows() > 0) {
                return false;
            } else {
                return true;
            }
        } elseif ($action == 'on_update') {
            if ($duplicate_email_check->num_rows() > 0) {
                if ($duplicate_email_check->row()->id == $user_id) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return true;
            }
        }
    }
	
	public function check_dual_field_duplication($action = "", $table="", $field1="", $field1_value="", $field2="", $field2_value="", $user_id = ""){
			$this->db->select('id')->from($table)->where($field1, $field1_value)->where($field2, $field2_value);
			$query = $this->db->get();

			if ($action == 'on_create') {
				if ($query->num_rows() > 0) {
					return false; // Duplicate exists
				} else {
					return true; // No duplicate
				}
			} elseif ($action == 'on_update') {
				if ($query->num_rows() > 0) {
					// Check if the found record's ID matches the provided user_id
					if ($query->row()->id == $user_id) {
						return true; // Duplicate exists, but it's the same record being updated
					} else {
						return false; // Duplicate exists and it's a different record
					}
				} else {
					return true; // No duplicate
				}
			}
		 }
     
			 
		 public function check_triple_field_duplication($action = "", $table="", $field1="", $field1_value="", $field2="", $field2_value="", $field3="", $field3_value="", $user_id = ""){
			$this->db->select('id')->from($table)
					 ->where($field1, $field1_value)
					 ->where($field2, $field2_value)
					 ->where($field3, $field3_value);
			$query = $this->db->get();

			if ($action == 'on_create') {
				if ($query->num_rows() > 0) {
					return false; // Duplicate exists
				} else {
					return true; // No duplicate
				}
			} elseif ($action == 'on_update') {
				if ($query->num_rows() > 0) {
					// Check if the found record's ID matches the provided user_id
					if ($query->row()->id == $user_id) {
						return true; // Duplicate exists, but it's the same record being updated
					} else {
						return false; // Duplicate exists and it's a different record
					}
				} else {
					return true; // No duplicate
				}
			}
		}
		
   public function create_unique_slug($table,$field,$title,$id="") {
        $slug_ = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($title)));
        $slug =slugify($slug_);
        $this->db->select('COUNT(*) AS NumHits');
        $this->db->from($table);
        $this->db->where($field, $slug);
		if($id!=''){
		  $this->db->where('id!=', $id);	
		}
        $row =  $this->db->get()->row_array(); 
        $numHits = $row['NumHits'];
        $slug_final=($numHits > 0) ? ($slug . '-' . $numHits) : $slug;    
        return $slug_final;
    }
    
    
	public function get_all_warehouse_list()   {
        $resultdata = array();
        $query = $this->db->query("SELECT id,name FROM warehouse where is_deleted='0' order by sort asc");
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $item) {
                $resultdata[] = array(
                    "id" => $item['id'],
                    "name" => $item['name']
                );
            }
        }
        return $resultdata;
    }
	
	public function get_batch_product($product_id,$warehouse_id)   {
        $resultdata = array();
       $query = $this->db->query("SELECT warehouse_name,product_name,item_code,SUM(quantity) as quantity FROM inventory WHERE warehouse_id='$warehouse_id' and item_code='$product_id' group by product_id LIMIT 1");
	   //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $item = $query->row_array();
                $resultdata= array(
                    "warehouse_name" => $item['warehouse_name'],
                    "product_name" => $item['product_name'],
                    "item_code" => $item['item_code'],
                    "quantity" => $item['quantity']
                );
            
        }
        return $resultdata;
    }
	
	public function get_batch_product_1($product_id,$warehouse_id)   {
       $resultdata = array();
       $query = $this->db->query("SELECT warehouse_name,product_name,product_id,categories,item_code,SUM(quantity) as quantity FROM inventory WHERE warehouse_id='$warehouse_id' and id='$product_id' group by product_id LIMIT 1");
	//    echo $this->db->last_query(); exit();
        if ($query->num_rows() > 0) {
            $item = $query->row_array();

            $size_label = '';
            $category = $this->common_model->getRowById('categories', 'name', ['id' => $item['categories']]);
            $size_label = $category['name'] ?? '-';

            $resultdata= array(
                "warehouse_name" => $item['warehouse_name'],
                "product_name" => $item['product_name'],
                "product_id" => $item['product_id'],
                "category" => $size_label,
                "item_code" => $item['item_code'],
                "quantity" => $item['quantity']
            );
        }
        return $resultdata;
    }
    
    public function check_attribute_duplication($action = "", $table="", $field="", $field_name = "",$attr_id="", $user_id = ""){
        $duplicate_email_check = $this->db->select('id')->get_where($table, array(
           'attribute_id' => $attr_id,
           $field => $field_name,
        ));
        
        if ($action == 'on_create') {
            if ($duplicate_email_check->num_rows() > 0) {
                return false;
            } else {
                return true;
            }
        } elseif ($action == 'on_update') {
            if ($duplicate_email_check->num_rows() > 0) {
                if ($duplicate_email_check->row()->id == $user_id) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return true;
            }
        }
    }
     
    function displayTreeOptions($tree, $selectedValues, $parentName = '', $level = 0) {
      foreach ($tree as $category) {
			$name = ($parentName !== '') ? $parentName . ' > ' . $category['name'] : $category['name'];
			
			$name = ucwords(strtolower($name));

            if($category['parent_id'] != 0) {
                $selected = (in_array($category['id'], $selectedValues)) ? 'selected' : '';
                echo '<option value="' . $category['id'] . '" ' . $selected . '>' . str_repeat('-', $level) . $name . "</option>";
            }

			if (isset($category['children'])) {
			   $this->displayTreeOptions($category['children'], $selectedValues, $name, $level + 1);
			}
		}
    }

    public function getSessionCompanies() {
        $user_id = $this->session->userdata('super_user_id');
        $type = $this->session->userdata('super_type');

        $user = $this->getRowById('sys_users', 'company_id', array('id' => $user_id));
        if($user != ''){
            $company_id = $user['company_id'];

            $keyword = '';
            if($type == 'staff') {
                $keyword = " AND id IN (".$company_id.")";
            }

            $query = $this->db->query("SELECT * FROM company WHERE is_deleted = '0' $keyword");
            if($query->num_rows()>0){
                $sql = $query->result_array();
                return $sql;
            } else {
                return '';
            }
        } else{
           return '';
        }
    }

    /**
     * All companies for company-customer / company-supplier dropdowns.
     * Always excludes session company; optionally excludes already-linked IDs.
     */
    public function getLinkCompanies($exclude_ids = [])
    {
        $session_company_id = (int) $this->session->userdata('company_id');
        $exclude = array_unique(array_filter(array_map('intval', (array) $exclude_ids)));
        if ($session_company_id > 0) {
            $exclude[] = $session_company_id;
        }
        $exclude = array_unique($exclude);

        $sql = "SELECT id, name FROM company WHERE is_deleted = '0'";
        if (!empty($exclude)) {
            $sql .= " AND id NOT IN (" . implode(',', $exclude) . ")";
        }
        $sql .= " ORDER BY name ASC";

        return $this->db->query($sql)->result_array();
    }

    public function getUsedCompanyCustomerIds($session_company_id, $exclude_customer_id = 0)
    {
        $session_company_id = (int) $session_company_id;
        $exclude_customer_id = (int) $exclude_customer_id;
        if ($session_company_id <= 0) {
            return [];
        }

        $exclude_sql = $exclude_customer_id > 0 ? " AND id != " . $exclude_customer_id : "";
        $query = $this->db->query(
            "SELECT customer_company_id FROM customer
             WHERE is_deleted = '0' AND is_company_customer = 1
             AND customer_company_id IS NOT NULL
             AND FIND_IN_SET('" . $session_company_id . "', company_id)
             $exclude_sql"
        );

        $ids = [];
        foreach ($query->result_array() as $row) {
            $ids[] = (int) $row['customer_company_id'];
        }
        return array_values(array_unique(array_filter($ids)));
    }

    public function getUsedCompanySupplierIds($session_company_id, $exclude_supplier_id = 0)
    {
        $session_company_id = (int) $session_company_id;
        $exclude_supplier_id = (int) $exclude_supplier_id;
        if ($session_company_id <= 0) {
            return [];
        }

        $exclude_sql = $exclude_supplier_id > 0 ? " AND id != " . $exclude_supplier_id : "";
        $query = $this->db->query(
            "SELECT company_supplier_id FROM supplier
             WHERE is_deleted = '0' AND type = 'local' AND is_company_supplier = 1
             AND company_supplier_id IS NOT NULL
             AND company_id = '" . $session_company_id . "'
             $exclude_sql"
        );

        $ids = [];
        foreach ($query->result_array() as $row) {
            $ids[] = (int) $row['company_supplier_id'];
        }
        return array_values(array_unique(array_filter($ids)));
    }

    public function companyCustomerLinkExists($session_company_id, $target_company_id, $exclude_customer_id = 0)
    {
        $session_company_id = (int) $session_company_id;
        $target_company_id = (int) $target_company_id;
        $exclude_customer_id = (int) $exclude_customer_id;
        if ($session_company_id <= 0 || $target_company_id <= 0) {
            return false;
        }

        $this->db->from('customer');
        $this->db->where('is_deleted', 0);
        $this->db->where('is_company_customer', 1);
        $this->db->where('customer_company_id', $target_company_id);
        $this->db->where("FIND_IN_SET(" . $session_company_id . ", company_id) > 0", null, false);
        if ($exclude_customer_id > 0) {
            $this->db->where('id !=', $exclude_customer_id);
        }
        return $this->db->count_all_results() > 0;
    }

    /**
     * Company customers owned by the session (or given) company.
     */
    public function getSessionCompanyCustomers($owner_company_id = null)
    {
        $owner_company_id = (int) ($owner_company_id !== null ? $owner_company_id : $this->session->userdata('company_id'));
        if ($owner_company_id <= 0) {
            return [];
        }

        $query = $this->db->query(
            "SELECT id, company_name, customer_company_id, customer_company_name,
                    address, address_2, pincode, gst_name, gst_no,
                    state_id, state_name, city_id, city_name,
                    owner_name, owner_email, owner_mobile
             FROM customer
             WHERE is_deleted = '0' AND type = 'customer' AND is_company_customer = 1
             AND customer_company_id IS NOT NULL AND customer_company_id != 0
             AND FIND_IN_SET(" . $owner_company_id . ", company_id) > 0
             ORDER BY company_name ASC"
        );

        return $query->result_array();
    }

    /**
     * Company customer owned by $owner_company_id representing linked company $linked_company_id.
     */
    public function getCompanyCustomerByLink($owner_company_id, $linked_company_id)
    {
        $owner_company_id = (int) $owner_company_id;
        $linked_company_id = (int) $linked_company_id;
        if ($owner_company_id <= 0 || $linked_company_id <= 0) {
            return null;
        }

        $query = $this->db->query(
            "SELECT *
             FROM customer
             WHERE is_deleted = '0' AND type = 'customer' AND is_company_customer = 1
             AND customer_company_id = " . $linked_company_id . "
             AND FIND_IN_SET(" . $owner_company_id . ", company_id) > 0
             LIMIT 1"
        );

        $row = $query->row_array();
        return !empty($row) ? $row : null;
    }

    /**
     * Local company-supplier owned by $owner_company_id representing linked company $linked_company_id.
     */
    public function getCompanySupplierByLink($owner_company_id, $linked_company_id)
    {
        $owner_company_id = (int) $owner_company_id;
        $linked_company_id = (int) $linked_company_id;
        if ($owner_company_id <= 0 || $linked_company_id <= 0) {
            return null;
        }

        $query = $this->db->query(
            "SELECT *
             FROM supplier
             WHERE is_deleted = '0' AND type = 'local' AND is_company_supplier = 1
             AND company_id = " . $owner_company_id . "
             AND company_supplier_id = " . $linked_company_id . "
             LIMIT 1"
        );

        $row = $query->row_array();
        return !empty($row) ? $row : null;
    }

    public function companySupplierLinkExists($session_company_id, $target_company_id, $exclude_supplier_id = 0)
    {
        $session_company_id = (int) $session_company_id;
        $target_company_id = (int) $target_company_id;
        $exclude_supplier_id = (int) $exclude_supplier_id;
        if ($session_company_id <= 0 || $target_company_id <= 0) {
            return false;
        }

        $this->db->from('supplier');
        $this->db->where('is_deleted', 0);
        $this->db->where('type', 'local');
        $this->db->where('is_company_supplier', 1);
        $this->db->where('company_id', $session_company_id);
        $this->db->where('company_supplier_id', $target_company_id);
        if ($exclude_supplier_id > 0) {
            $this->db->where('id !=', $exclude_supplier_id);
        }
        return $this->db->count_all_results() > 0;
    }

    /**
     * Merge non-empty optional fields into reciprocal insert payload.
     */
    private function mergeNonEmptyFields(array &$data, array $extras, array $allowed_keys)
    {
        foreach ($allowed_keys as $key) {
            if (!array_key_exists($key, $extras)) {
                continue;
            }
            $value = $extras[$key];
            if ($value === null) {
                continue;
            }
            if (is_string($value) && trim($value) === '') {
                continue;
            }
            if ($value === 0 || $value === '0') {
                // Allow zero IDs to be skipped; numeric zero for ids is empty
                if (in_array($key, ['state_id', 'city_id', 'country_id'], true)) {
                    continue;
                }
            }
            $data[$key] = $value;
        }
    }

    /**
     * Ensure target company B has a local supplier representing session company A.
     * $extras may include address/phone/gst/location copied from the customer form.
     */
    public function ensureReciprocalLocalSupplier($session_company_id, $target_company_id, $extras = [])
    {
        $session_company_id = (int) $session_company_id;
        $target_company_id = (int) $target_company_id;
        if ($session_company_id <= 0 || $target_company_id <= 0) {
            return false;
        }

        if ($this->companySupplierLinkExists($target_company_id, $session_company_id)) {
            return true;
        }

        $session_company = $this->db->select('id, name')
            ->where('id', $session_company_id)
            ->where('is_deleted', 0)
            ->get('company')
            ->row_array();
        if (empty($session_company)) {
            return false;
        }

        $user_id   = (int) $this->session->userdata('super_user_id');
        $user_name = (string) $this->session->userdata('super_name');

        $data = [
            'company_id'            => $target_company_id,
            'is_company_supplier'   => 1,
            'company_supplier_id'   => $session_company_id,
            'company_supplier_name' => $session_company['name'],
            'type'                  => 'local',
            'name'                  => $session_company['name'],
            'outstanding_rmb'       => 0.00,
            'outstanding_inr'       => 0.00,
            'outstanding_usd'       => 0.00,
            'added_by_id'           => $user_id,
            'added_by_name'         => $user_name,
            'added_date'            => date('Y-m-d H:i:s'),
            'is_deleted'            => 0,
        ];

        $this->mergeNonEmptyFields($data, (array) $extras, [
            'address', 'address_2', 'address_3', 'pincode',
            'contact_name', 'contact_no', 'c_code', 'email', 'tel_no', 't_code',
            'gst_name', 'gst_no',
            'country_id', 'country_name', 'state_id', 'state_name', 'city_id', 'city_name', 'state_code',
        ]);

        return (bool) $this->db->insert('supplier', $data);
    }

    /**
     * Ensure target company B has a company-customer representing session company A.
     * $extras may include address/phone/gst/location copied from the supplier form.
     */
    public function ensureReciprocalCompanyCustomer($session_company_id, $target_company_id, $extras = [])
    {
        $session_company_id = (int) $session_company_id;
        $target_company_id = (int) $target_company_id;
        if ($session_company_id <= 0 || $target_company_id <= 0) {
            return false;
        }

        if ($this->companyCustomerLinkExists($target_company_id, $session_company_id)) {
            return true;
        }

        $session_company = $this->db->select('id, name')
            ->where('id', $session_company_id)
            ->where('is_deleted', 0)
            ->get('company')
            ->row_array();
        if (empty($session_company)) {
            return false;
        }

        $user_id   = (int) $this->session->userdata('super_user_id');
        $user_name = (string) $this->session->userdata('super_name');

        $data = [
            'company_id'            => (string) $target_company_id,
            'type'                  => 'customer',
            'company_name'          => $session_company['name'],
            'is_company_customer'   => 1,
            'customer_company_id'   => $session_company_id,
            'customer_company_name' => $session_company['name'],
            'is_distributor'        => 0,
            'outstanding'           => 0.00,
            'outstanding_limit'     => 0.00,
            'added_by_id'           => $user_id,
            'added_by_user_id'      => $user_id,
            'added_by_name'         => $user_name,
            'added_date'            => date('Y-m-d H:i:s'),
            'is_deleted'            => 0,
        ];

        $this->mergeNonEmptyFields($data, (array) $extras, [
            'address', 'address_2', 'pincode',
            'owner_name', 'owner_email', 'owner_mobile', 'owner_whatsapp',
            'gst_name', 'gst_no',
            'state_id', 'state_name', 'city_id', 'city_name',
        ]);

        return (bool) $this->db->insert('customer', $data);
    }
    
    public function getSessionCustomers() {
        $user_id = $this->session->userdata('super_user_id');
        $company_id = $this->session->userdata('company_id');
        $type = $this->session->userdata('super_type');
        $customers = [];
        if($type == 'Inventory') {
            $query = $this->db->query("SELECT * FROM customer WHERE type='customer' AND is_deleted = '0' AND FIND_IN_SET('" . $company_id . "', company_id) ");
        } else {
            if($user_id != 7) {
                $query = $this->db->query("SELECT * FROM customer WHERE type='customer' AND is_deleted = '0' AND FIND_IN_SET('" . $company_id . "', company_id) ");
            } else {
                $query = $this->db->query("SELECT * FROM customer WHERE type='customer' AND is_deleted = '0' AND FIND_IN_SET('" . $company_id . "', company_id) AND added_by_id = '" . $user_id . "' ");
            }
        }

        if($query->num_rows() > 0) {
            $customers = $query->result_array();
        }

        return $customers;
    }

    public function getSessionWarehouse() {
        $warehouse = [];
        $company_id = $this->session->userdata('company_id');

        $query = $this->db->query("SELECT * FROM warehouse WHERE is_deleted = '0' AND company_id = '" . $company_id . "' ORDER BY sort ASC");

        if($query->num_rows() > 0) {
            $warehouse = $query->result_array();
        }

        return $warehouse;
    }

    public function markInvoiceGenerated($id) {
        $total_batch = $this->db->query("SELECT id FROM sales_order_product_batch WHERE order_id='$id'")->num_rows();
        $completed_batch = $this->db->query("SELECT id FROM sales_order_product_batch WHERE order_id='$id' AND (white_qty = recieved_qty AND black_qty = recieved_black_qty)")->num_rows();

        if($total_batch > 0 && $total_batch == $completed_batch){
            $this->db->where('id', $id)->update('sales_order', array('is_generated' => '1'));
        } else {
            $this->db->where('id', $id)->update('sales_order', array('is_generated' => '0'));
        }
    }

    public function update_replace_product($status, $po_id, $product_id, $quantity) {
        $quantity = (int)$quantity;
        if ($quantity <= 0) {
            return null;
        }

        $next_status = '';
        if ($status === 'pending') {
            $next_status = 'po';
        } elseif ($status === 'po') {
            $next_status = 'loading';
        } elseif ($status === 'loading') {
            $next_status = 'received';
        } else {
            return null;
        }

        $this->db->trans_start();

        // Fetch all matching entries that are not deleted, sorted by id ascending (FIFO)
        $query = $this->db->query(
            "SELECT * FROM replace_products WHERE product_id = ? AND type = ? AND is_deleted = 0 ORDER BY id ASC",
            array($product_id, $status)
        );
        $entries = $query->result_array();

        if (empty($entries)) {
            $this->db->trans_complete();
            return true;
        }

        $remaining_qty = $quantity;
        $current_user_id = $this->session->userdata('super_user_id');
        $added_by = !empty($current_user_id) ? $current_user_id : null;

        foreach ($entries as $entry) {
            if ($remaining_qty <= 0) {
                break;
            }

            $entry_qty = (int)$entry['qty'];

            if ($entry_qty <= $remaining_qty) {
                // Completely consume this entry
                $remaining_qty -= $entry_qty;

                // Mark the old entry as deleted and set qty to 0
                $this->db->where('id', $entry['id'])->update('replace_products', array('qty' => 0, 'is_deleted' => 1));

                // Insert a new entry with the next status
                $new_entry = array(
                    'order_id'      => $entry['order_id'],
                    'order_prod_id' => $entry['order_prod_id'],
                    'prev_id'       => $entry['id'],
                    'po_id'         => $po_id,
                    'type'          => $next_status,
                    'product_id'    => $entry['product_id'],
                    'product_name'  => $entry['product_name'],
                    'item_code'     => $entry['item_code'],
                    'qty'           => $entry_qty,
                    'added_by'      => !empty($added_by) ? $added_by : $entry['added_by'],
                    'is_deleted'    => 0
                );
                $this->db->insert('replace_products', $new_entry);

            } else {
                // Partially consume this entry
                $consumed_qty = $remaining_qty;
                $leftover_qty = $entry_qty - $consumed_qty;

                // Update the old entry with the leftover quantity
                $this->db->where('id', $entry['id'])->update('replace_products', array('qty' => $leftover_qty));

                // Insert a new entry with the next status and consumed quantity
                $new_entry = array(
                    'order_id'      => $entry['order_id'],
                    'order_prod_id' => $entry['order_prod_id'],
                    'prev_id'       => $entry['id'],
                    'po_id'         => $po_id,
                    'type'          => $next_status,
                    'product_id'    => $entry['product_id'],
                    'product_name'  => $entry['product_name'],
                    'item_code'     => $entry['item_code'],
                    'qty'           => $consumed_qty,
                    'added_by'      => !empty($added_by) ? $added_by : $entry['added_by'],
                    'is_deleted'    => 0
                );
                $this->db->insert('replace_products', $new_entry);

                // Set remaining quantity to 0 as we've satisfied the requested quantity
                $remaining_qty = 0;
            }
        }

        $this->db->trans_complete();

        return true;
    }

    public function revert_replace_products($po_id, $product_id, $type = 'po') {
        $po_id = intval($po_id);
        $product_id = intval($product_id);
        
        $this->db->trans_start();
        
        // Fetch all replace products entries with type = $type and po_id = $po_id for this product
        $query = $this->db->get_where('replace_products', array(
            'po_id' => $po_id,
            'product_id' => $product_id,
            'type' => $type
        ));
        $entries = $query->result_array();
        
        foreach ($entries as $entry) {
            $prev_id = $entry['prev_id'];
            $qty = intval($entry['qty']);
            
            if (!empty($prev_id)) {
                // Get the original entry
                $prev_query = $this->db->get_where('replace_products', array('id' => $prev_id));
                if ($prev_query->num_rows() > 0) {
                    $prev_entry = $prev_query->row_array();
                    $new_qty = intval($prev_entry['qty']) + $qty;
                    
                    // Restore original quantity and mark is_deleted = 0
                    $this->db->where('id', $prev_id)->update('replace_products', array(
                        'qty' => $new_qty,
                        'is_deleted' => 0
                    ));
                }
            }
            
            // Delete this entry
            $this->db->where('id', $entry['id'])->delete('replace_products');
        }
        
        $this->db->trans_complete();
        return true;
    }
}

if (!function_exists('clean_and_escape')) {
  function clean_and_escape($str){
        $CI =& get_instance();
        $CI->load->helper('security');

        // Remove white spaces and escape the string
        $cleaned_str = html_escape(trim($str));

        return $cleaned_str;
    }
}
