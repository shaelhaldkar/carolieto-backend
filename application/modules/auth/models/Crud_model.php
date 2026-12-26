<?php

defined('BASEPATH') or exit('No direct script access allowed!');


#[\AllowDynamicProperties]
class Crud_model extends CI_Model

{



    public function get_all_rows_count($table)

    {

        $query = $this->db->select('*')

            ->from($table)

            ->get();

        $rows = $query->num_rows();

        return $rows;

    }



    // public function get_all_rows_count_where($table,$where)

    // {

    //     $query = $this->db->select('*')

    //                     ->from($table)

    //                     ->where($where)

    //                     ->get();

    //     $rows = $query->num_rows();

    //     return $rows;

    // }



    public function get_all_rows_count_where($table, $where)

    {

        $query = $this->db->select('*')

            ->from($table)

            ->where($where)

            ->get();

        

        $rows = $query->num_rows();

        return $rows;

    }









    public function insert_data($table, $data)

    {

        $result = $this->db->insert($table, $data);

        if ($result == true) {

            return true;

        }

        return false;

    }





    public function insert_data_new($table, $data)

    {

        $email = $data['email_id']; // Ensure 'email_id' exists in $data

        $query = $this->db->where('email_id', $email)->get($table);



        if ($query->num_rows() > 0) {

            $this->db->where('email_id', $email);

            $update_data = ['verification_code' => $data['verification_code']];

            $result = $this->db->update($table, $update_data);

            

            return $result ? true : false;

        } else {

            return $this->insert_data($table, $data);

        }

    }

    







    public function insert_bulk_data($table, $data)

    {

        $result = $this->db->insert_batch($table, $data);

        if ($result == true) {

            return true;

            exit;

        }

        return false;

    }









    public function update_data($table, $data, $where)

    {

        $result = $this->db->set($data)

            ->where($where)

            ->update($table);

        if ($result == true) {

            return true;

            exit;

        }



        return false;



    }





    public function get_single_data($column, $table)

    {

        $data = $this->db->select($column)

            ->from($table)

            ->get()

            ->row();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }





    public function query($sql)

    {

        $data = $this->db->query($sql)->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return false;

    }





    public function get_single_data_where($column, $table, $where)

    {

        $data = $this->db->select($column)

            ->from($table)

            ->where($where)

            ->get()

            ->row();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }









    public function get_all_data($column, $table, $order_by = "id DESC")

    {

        $data = $this->db->select($column)

            ->from($table)

            ->order_by($order_by)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }





    public function get_all_data_where($column, $table, $where = ['1' => 1], $order_by = 'id DESC')

    {

        $data = $this->db->select($column)

            ->from($table)

            ->where($where)

            ->order_by($order_by)

            ->get()

            ->result();



        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }





    public function get_all_data_order_by_limit($column, $table, $order_by, $start, $length)

    {

        $data = $this->db->select($column)

            ->from($table)

            ->order_by($order_by)

            ->limit($start, $length)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }



    public function get_all_data_where_order_by_limit($column, $table, $where, $order_by, $start, $length)

    {

        $data = $this->db->select($column)

            ->from($table)

            ->where($where)

            ->order_by($order_by)

            ->limit($start, $length)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }







    public function get_single_data_join_where($column, $table, $join, $where, $order_by = 'id DESC')

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->where($where)

            ->order_by($order_by)

            ->get()

            ->row();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }







    public function get_all_data_join($column, $table, $join, $order_by = 'id DESC')

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->order_by($table . '.' . $order_by)

            ->get()

            ->result();

        // echo $this->db->last_query();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }





    public function get_all_data_join_order_limit($column, $table, $join, $order_by = 'id DESC', $limit = '')

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->order_by($table . '.' . $order_by)

            ->limit($limit)

            ->get()

            ->result();

        // echo $this->db->last_query();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }









    public function get_all_data_join_where_order_limit($column, $table, $join, $where, $order_by, $limit, $offset)

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->where($where)

            ->order_by($table . '.' . $order_by)

            ->limit($limit, $offset)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }





    public function get_all_data_join_where($column, $table, $join, $where, $order_by = 'id DESC')

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->where($where)

            ->order_by($order_by)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }





    public function get_all_data_join_order_by_group_by($column, $table, $join, $order_by, $group_by)

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->order_by($order_by)

            ->group_by($group_by)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }







    public function get_all_data_join_where_group_by($column, $table, $join, $where, $group_by)

    {

        $join = explode(',', $join);

        $data = $this->db->select($column)

            ->from($table)

            ->join($join[0], $join[1], $join[2])

            ->where($where)

            ->group_by($order_by)

            ->get()

            ->result();

        if (!empty($data)) {

            return $data;

            exit;

        }

        return [];

    }









    public function delete_data($table, $condtion)

    {

        $result = $this->db->where($condtion)

            ->delete($table);



        if ($result == true) {

            return true;

            exit;

        }

        return false;

    }







}

