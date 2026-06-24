<?php
class Commeninfo extends CI_Model {

    public function Getmenuprivilege() {
        $userID = $_SESSION['userid'];
        $menuprivilegearray = array();

        // Get active menus
        $sql = "SELECT `idtbl_menu_list`, `menu_name` 
                FROM `tbl_menu_list` 
                WHERE `status` = ?";
        $respond = $this->db->query($sql, array(1));

        foreach ($respond->result() as $row) {
            $menucheckID = $row->idtbl_menu_list;
            $menuname = str_replace(" ", "_", $row->menu_name);

            // Check privilege for this user and menu
            $sqlprivilegecheck = "SELECT 
                                    `can_add`, 
                                    `can_edit`, 
                                    `can_statuschange`, 
                                    `can_remove`, 
                                    `access_status`, 
                                    `tbl_menu_list_idtbl_menu_list` 
                                FROM `tbl_privilege` 
                                WHERE `tbl_user_idtbl_user` = ? 
                                AND `tbl_menu_list_idtbl_menu_list` = ? 
                                AND `status` = ?";
            $respondprivilegecheck = $this->db->query($sqlprivilegecheck, array($userID, $menucheckID, 1));

            if ($respondprivilegecheck->num_rows() > 0) {
                $rowPriv = $respondprivilegecheck->row();
                $objmenu = new stdClass();

                $objmenu->add = $rowPriv->can_add;
                $objmenu->edit = $rowPriv->can_edit;
                $objmenu->statuschange = $rowPriv->can_statuschange;
                $objmenu->remove = $rowPriv->can_remove;
                $objmenu->access_status = $rowPriv->access_status;
                $objmenu->menuid = $rowPriv->tbl_menu_list_idtbl_menu_list;
                $objmenu->menuname = $menuname;

                array_push($menuprivilegearray, $objmenu);
            }
        }

        return $menuprivilegearray;
    }



    

    /**
     * Get menu access for specific user with detailed permissions
     * This function is used by menubar and other components
     */
    public function GetUserMenuAccess($userID = null) {
        if ($userID === null) {
            $userID = $_SESSION['userid'];
        }

        $menuAccess = array();

        // Get all active menus
        $menus = $this->db->query("SELECT idtbl_menu_list, menu_name FROM tbl_menu_list WHERE status = 1")->result();

        foreach ($menus as $menu) {
            $menuID = $menu->idtbl_menu_list;
            
            // Check user privileges for this menu
            $privilege = $this->db->query("
                SELECT can_add, can_edit, can_statuschange, can_remove, access_status 
                FROM tbl_privilege 
                WHERE tbl_user_idtbl_user = ? 
                AND tbl_menu_list_idtbl_menu_list = ? 
                AND status = 1
            ", array($userID, $menuID))->row();

            if ($privilege) {
                $menuAccess[$menuID] = array(
                    'menu_id' => $menuID,
                    'menu_name' => $menu->menu_name,
                    'can_add' => $privilege->can_add,
                    'can_edit' => $privilege->can_edit,
                    'can_statuschange' => $privilege->can_statuschange,
                    'can_remove' => $privilege->can_remove,
                    'access_status' => $privilege->access_status,
                    'has_access' => ($privilege->access_status == 1)
                );
            } else {
                // No privilege record found - default to no access
                $menuAccess[$menuID] = array(
                    'menu_id' => $menuID,
                    'menu_name' => $menu->menu_name,
                    'can_add' => 0,
                    'can_edit' => 0,
                    'can_statuschange' => 0,
                    'can_remove' => 0,
                    'access_status' => 0,
                    'has_access' => false
                );
            }
        }

        return $menuAccess;
    }

    /**
     * Check if user has access to specific menu
     */
    public function CheckMenuAccess($menuID, $userID = null) {
        if ($userID === null) {
            $userID = $_SESSION['userid'];
        }

        $result = $this->db->query("
            SELECT access_status 
            FROM tbl_privilege 
            WHERE tbl_user_idtbl_user = ? 
            AND tbl_menu_list_idtbl_menu_list = ? 
            AND status = 1
        ", array($userID, $menuID))->row();

        return ($result && $result->access_status == 1);
    }

    /**
     * Check specific permission for a menu
     */
    public function CheckPermission($menuID, $permissionType, $userID = null) {
        if ($userID === null) {
            $userID = $_SESSION['userid'];
        }

        $columnMap = array(
            'add' => 'can_add',
            'edit' => 'can_edit',
            'statuschange' => 'can_statuschange',
            'remove' => 'can_remove',
            'access' => 'access_status'
        );

        $column = isset($columnMap[$permissionType]) ? $columnMap[$permissionType] : 'access_status';

        $result = $this->db->query("
            SELECT $column 
            FROM tbl_privilege 
            WHERE tbl_user_idtbl_user = ? 
            AND tbl_menu_list_idtbl_menu_list = ? 
            AND status = 1
        ", array($userID, $menuID))->row();

        return ($result && $result->$column == 1);
    }

    /**
     * Get all accessible menus for user (for menubar)
     */
    public function GetAccessibleMenus($userID = null) {
        if ($userID === null) {
            $userID = $_SESSION['userid'];
        }

        return $this->db->query("
            SELECT m.idtbl_menu_list, m.menu_name, p.access_status
            FROM tbl_menu_list m
            LEFT JOIN tbl_privilege p ON m.idtbl_menu_list = p.tbl_menu_list_idtbl_menu_list 
                AND p.tbl_user_idtbl_user = ? 
                AND p.status = 1
            WHERE m.status = 1 
            AND (p.access_status = 1 OR p.access_status IS NULL)
            ORDER BY m.idtbl_menu_list
        ", array($userID))->result();
    }
}
?>