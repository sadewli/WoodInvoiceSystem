<?php 
$controllermenu = $this->router->fetch_class();
$functionmenu = uri_string();
$functionmenu2 = $this->router->fetch_method();

$menuprivilegearray = $menuaccess;


if($functionmenu2 == 'Useraccount'){
    $addcheck = checkprivilege($menuprivilegearray, 2, 1);
    $editcheck = checkprivilege($menuprivilegearray, 2, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 2, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 2, 4);
}
else if($functionmenu2 == 'Usertype'){
    $addcheck = checkprivilege($menuprivilegearray, 3, 1);
    $editcheck = checkprivilege($menuprivilegearray, 3, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 3, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 3, 4);
}
else if($functionmenu2 == 'Userprivilege'){
    $addcheck = checkprivilege($menuprivilegearray, 4, 1);
    $editcheck = checkprivilege($menuprivilegearray, 4, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 4, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 4, 4);
}
else if($functionmenu2 == 'Newgrn'){
    $addcheck = checkprivilege($menuprivilegearray, 8, 1);
    $editcheck = checkprivilege($menuprivilegearray, 8, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 8, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 8, 4);
}
else if($functionmenu2 == 'Grnlist'){
    $addcheck = checkprivilege($menuprivilegearray, 9, 1);
    $editcheck = checkprivilege($menuprivilegearray, 9, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 9, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 9, 4);
}

else if($functionmenu2 == 'index' && $controllermenu == 'invoice'){
    $addcheck = checkprivilege($menuprivilegearray, 5, 1);  // Log Measure Menu ID = 5
    $editcheck = checkprivilege($menuprivilegearray, 5, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 5, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 5, 4); 
}
else if($functionmenu2 == 'list' && $controllermenu == 'invoice'){
    $addcheck = checkprivilege($menuprivilegearray, 6, 1);  // Invoice List Menu ID = 6
    $editcheck = checkprivilege($menuprivilegearray, 6, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 6, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 6, 4); 
} 
else if($functionmenu2 == 'Suppliermanagement'){
    $addcheck = checkprivilege($menuprivilegearray, 7, 1);  // Supplier Management Menu ID = 7
    $editcheck = checkprivilege($menuprivilegearray, 7, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 7, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 7, 4); 
}
else if($functionmenu2 == 'Woodtypemanagement'){
    $addcheck = checkprivilege($menuprivilegearray, 13, 1);  // Changed from 8 to 13
    $editcheck = checkprivilege($menuprivilegearray, 13, 2); // Changed from 8 to 13
    $statuscheck = checkprivilege($menuprivilegearray, 13, 3); // Changed from 8 to 13
    $deletecheck = checkprivilege($menuprivilegearray, 13, 4); // Changed from 8 to 13
}

else if($functionmenu2 == 'Buildpallet'){
    $addcheck = checkprivilege($menuprivilegearray, 10, 1);
    $editcheck = checkprivilege($menuprivilegearray, 10, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 10, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 10, 4);
}
else if($functionmenu2 == 'Builtpallets'){
    $addcheck = checkprivilege($menuprivilegearray, 11, 1);
    $editcheck = checkprivilege($menuprivilegearray, 11, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 11, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 11, 4);
}
else if($functionmenu2 == 'Pallettypes'){
    $addcheck = checkprivilege($menuprivilegearray, 12, 1);
    $editcheck = checkprivilege($menuprivilegearray, 12, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 12, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 12, 4);
}
else if($functionmenu2 == 'index' && $controllermenu == 'reports'){
    $addcheck = checkprivilege($menuprivilegearray, 13, 1);
    $editcheck = checkprivilege($menuprivilegearray, 13, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 13, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 13, 4);
}
else if($functionmenu2 == 'Piecesmanagement'){
    $addcheck = checkprivilege($menuprivilegearray, 14, 1);  
    $editcheck = checkprivilege($menuprivilegearray, 14, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 14, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 14, 4); 

}

else if($functionmenu2 == 'Customermanagement'){
    $addcheck = checkprivilege($menuprivilegearray, 16, 1);  // Customer Management Menu ID = 16
    $editcheck = checkprivilege($menuprivilegearray, 16, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 16, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 16, 4); 
}
else if($functionmenu2 == 'index' && $controllermenu == 'in_out_report'){
    $addcheck = checkprivilege($menuprivilegearray, 17, 1);
    $editcheck = checkprivilege($menuprivilegearray, 17, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 17, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 17, 4);
}
else if($functionmenu2 == 'index' && $controllermenu == 'Stock'){
    $addcheck = checkprivilege($menuprivilegearray, 18, 1);
    $editcheck = checkprivilege($menuprivilegearray, 18, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 18, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 18, 4);
}



else if($functionmenu2 == 'Employeemanagement' && $controllermenu == 'Employee'){
    $addcheck = checkprivilege($menuprivilegearray, 19, 1);
    $editcheck = checkprivilege($menuprivilegearray, 19, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 19, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 19, 4);
}

// Production Entry menu check
else if($functionmenu2 == 'ProductionEntry' && $controllermenu == 'Production'){
    $addcheck = checkprivilege($menuprivilegearray, 20, 1);
    $editcheck = checkprivilege($menuprivilegearray, 20, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 20, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 20, 4);
}

// Production List menu check
else if($functionmenu2 == 'ProductionList' && $controllermenu == 'Production'){
    $addcheck = checkprivilege($menuprivilegearray, 21, 1);
    $editcheck = checkprivilege($menuprivilegearray, 21, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 21, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 21, 4);
}

// Finished Inventory menu check
else if($functionmenu2 == 'FinishedInventory' && $controllermenu == 'Production'){
    $addcheck = checkprivilege($menuprivilegearray, 22, 1);
    $editcheck = checkprivilege($menuprivilegearray, 22, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 22, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 22, 4);
}
else if($functionmenu2 == 'Locationmanagement' && $controllermenu == 'Location'){
    $addcheck = checkprivilege($menuprivilegearray, 23, 1);
    $editcheck = checkprivilege($menuprivilegearray, 23, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 23, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 23, 4);
}


else if($functionmenu2 == 'Customerinquiry' && $controllermenu == 'Customerinquiry'){
    $addcheck = checkprivilege($menuprivilegearray, 24, 1);
    $editcheck = checkprivilege($menuprivilegearray, 24, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 24, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 24, 4);
}
// Approve_inquiries menu check
else if($functionmenu2 == 'Approve_inquiries' && $controllermenu == 'Approve_inquiries'){
    $addcheck = checkprivilege($menuprivilegearray, 25, 1);
    $editcheck = checkprivilege($menuprivilegearray, 25, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 25, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 25, 4);
}
// Itemprice menu check
else if($functionmenu2 == 'Itemprice' && $controllermenu == 'Itemprice'){
    $addcheck = checkprivilege($menuprivilegearray, 26, 1);
    $editcheck = checkprivilege($menuprivilegearray, 26, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 26, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 26, 4);

    
}

// Customerporder menu check එක add කරන්න
else if($functionmenu2 == 'Customerporder' && $controllermenu == 'Customerporder'){
    $addcheck = checkprivilege($menuprivilegearray, 27, 1);
    $editcheck = checkprivilege($menuprivilegearray, 27, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 27, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 27, 4);
}


else if($functionmenu2 == 'Suppliercategorymanagement'){
    $addcheck = checkprivilege($menuprivilegearray, 28, 1);  // Supplier Category Menu ID = 28
    $editcheck = checkprivilege($menuprivilegearray, 28, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 28, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 28, 4); 
}


// Income Main Categories (Menu ID = 29)
else if($functionmenu2 == 'IncomeMainCategory'){
    $addcheck = checkprivilege($menuprivilegearray, 29, 1);
    $editcheck = checkprivilege($menuprivilegearray, 29, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 29, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 29, 4);
}
// Income Sub Categories (Menu ID = 30)
else if($functionmenu2 == 'IncomeSubCategory'){
    $addcheck = checkprivilege($menuprivilegearray, 30, 1);
    $editcheck = checkprivilege($menuprivilegearray, 30, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 30, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 30, 4);
}
// Income Transactions (Menu ID = 31)
else if($functionmenu2 == 'IncomeTransaction'){
    $addcheck = checkprivilege($menuprivilegearray, 31, 1);
    $editcheck = checkprivilege($menuprivilegearray, 31, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 31, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 31, 4);
}

// Expense Main Categories (Menu ID = 32)
else if($functionmenu2 == 'ExpenseMainCategory'){
    $addcheck = checkprivilege($menuprivilegearray, 32, 1);
    $editcheck = checkprivilege($menuprivilegearray, 32, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 32, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 32, 4);
}
// Expense Sub Categories (Menu ID = 33)
else if($functionmenu2 == 'ExpenseSubCategory'){
    $addcheck = checkprivilege($menuprivilegearray, 33, 1);
    $editcheck = checkprivilege($menuprivilegearray, 33, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 33, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 33, 4);
}

// Expense Transactions (Menu ID = 34)
else if($functionmenu2 == 'ExpenseTransaction'){
    $addcheck = checkprivilege($menuprivilegearray, 34, 1);
    $editcheck = checkprivilege($menuprivilegearray, 34, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 34, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 34, 4);
}

else if($functionmenu2 == 'CustomerDeliveryLocations'){
    $addcheck = checkprivilege($menuprivilegearray, 35, 1);
    $editcheck = checkprivilege($menuprivilegearray, 35, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 35, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 35, 4);
}

// Income & Expense Report (Menu ID = 36)
else if($functionmenu2 == 'Incomeexpense'){
    $addcheck = checkprivilege($menuprivilegearray, 36, 1);
    $editcheck = checkprivilege($menuprivilegearray, 36, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 36, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 36, 4);
}

// Purchase Orders menu check
else if($functionmenu2 == 'Purchase_Orders' && $controllermenu == 'Purchase_Orders'){
    $addcheck = checkprivilege($menuprivilegearray, 37, 1);
    $editcheck = checkprivilege($menuprivilegearray, 37, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 37, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 37, 4);
}

else if($functionmenu2 == 'Dispatch_Invoice' && $controllermenu == 'Dispatch_Invoice'){
    $addcheck = checkprivilege($menuprivilegearray, 38, 1);
    $editcheck = checkprivilege($menuprivilegearray, 38, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 38, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 38, 4);
}

// Add Tax Management menu check
else if($functionmenu2 == 'TaxManagement'){
    $addcheck = checkprivilege($menuprivilegearray, 39, 1); // Menu ID 39
    $editcheck = checkprivilege($menuprivilegearray, 39, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 39, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 39, 4);
}

// Add SS Management menu check
else if($functionmenu2 == 'SSManagement'){
    $addcheck = checkprivilege($menuprivilegearray, 40, 1); // Menu ID 40
    $editcheck = checkprivilege($menuprivilegearray, 40, 2);
    $statuscheck = checkprivilege($menuprivilegearray, 40, 3);
    $deletecheck = checkprivilege($menuprivilegearray, 40, 4);
}

else if($functionmenu2 == 'GrnPiecesmanagement'){
    $addcheck = checkprivilege($menuprivilegearray, 41, 1);  
    $editcheck = checkprivilege($menuprivilegearray, 41, 2); 
    $statuscheck = checkprivilege($menuprivilegearray, 41, 3); 
    $deletecheck = checkprivilege($menuprivilegearray, 41, 4); 
}

function checkprivilege($arraymenu, $menuID, $type){
    foreach($arraymenu as $array){
        if($array->menuid == $menuID){
            if($type == 1){
                return $array->add;
            }
            else if($type == 2){
                return $array->edit;
            }
            else if($type == 3){
                return $array->statuschange;
            }
            else if($type == 4){
                return $array->remove;
            }
        }
    }
}
?>
<textarea class="d-none" id="actiontext"><?php if($this->session->flashdata('msg')) {echo $this->session->flashdata('msg');} ?></textarea>

<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">
            <div class="sidenav-menu-heading">Core</div>
            
            <!-- DASHBOARD -->
            <?php if(menucheck($menuprivilegearray, 1) == 1){ ?>
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Welcome/Dashboard'; ?>">
                <div class="nav-link-icon"><i class="fas fa-desktop"></i></div>
                Dashboard
            </a>
            <?php } ?>

           <?php if(menucheck($menuprivilegearray, 5)==1 || menucheck($menuprivilegearray, 6)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseInvoice" aria-expanded="false" aria-controls="collapseInvoice">
    <div class="nav-link-icon"><i class="fas fa-file-invoice"></i></div>
    Logs Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="invoice"){echo 'show';} ?>" id="collapseInvoice" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 5)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'invoice'; ?>">
            <i class="fas fa-plus-circle mr-1 text-secondary"></i> Log Measure
        </a>
        <?php } ?>
        <?php if(menucheck($menuprivilegearray, 6)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'invoice/list'; ?>">
            <i class="fas fa-list mr-1 text-secondary"></i> Invoice List
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>

           <!-- GRN MANAGEMENT -->
<?php if(menucheck($menuprivilegearray, 8)==1 || menucheck($menuprivilegearray, 9)==1 || menucheck($menuprivilegearray, 41)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseGrn" aria-expanded="false" aria-controls="collapseGrn">
    <div class="nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
    GRN Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Grn" || $controllermenu=="GrnPieces"){echo 'show';} ?>" id="collapseGrn" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 8)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark <?php if($controllermenu=="Grn" && $functionmenu2=="Newgrn"){echo 'active';} ?>" href="<?php echo base_url().'Grn/Newgrn'; ?>">
            <i class="fas fa-plus-circle mr-1 text-secondary"></i> New GRN
        </a>
        <?php } ?>
        
        <?php if(menucheck($menuprivilegearray, 9)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark <?php if($controllermenu=="Grn" && $functionmenu2=="Grnlist"){echo 'active';} ?>" href="<?php echo base_url().'Grn/Grnlist'; ?>">
            <i class="fas fa-list mr-1 text-secondary"></i> GRN Invoice List
        </a>
        <?php } ?>
        
        <?php if(menucheck($menuprivilegearray, 41)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark <?php if($controllermenu=="GrnPieces"){echo 'active';} ?>" href="<?php echo base_url().'GrnPieces/Piecesmanagement'; ?>">
            <i class="fas fa-cube mr-1 text-secondary"></i> GRN Pieces Type
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>


            

           <!-- PALLET MANAGEMENT -->
<?php if(menucheck($menuprivilegearray, 10)==1 || menucheck($menuprivilegearray, 11)==1 || menucheck($menuprivilegearray, 12)==1 || menucheck($menuprivilegearray, 14)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapsePallet" aria-expanded="false" aria-controls="collapsePallet">
    <div class="nav-link-icon"><i class="fas fa-pallet"></i></div>
    Pallet Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Pallet" || $controllermenu=="Pieces"){echo 'show';} ?>" id="collapsePallet" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 12)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Pallet/Pallettypes'; ?>">
            <i class="fas fa-cog mr-1 text-secondary"></i> Pallet Types
        </a>
        <?php } ?>

        <?php if(menucheck($menuprivilegearray, 14)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Pieces/Piecesmanagement'; ?>">
            <i class="fas fa-shapes mr-1 text-secondary"></i> Pieces Type Management
        </a>
        <?php } ?>

        <?php if(menucheck($menuprivilegearray, 10)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Pallet/Buildpallet'; ?>">
            <i class="fas fa-hammer mr-1 text-secondary"></i> Build BOM
        </a>
        <?php } ?>

        <?php if(menucheck($menuprivilegearray, 11)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Pallet/Builtpallets'; ?>">
            <i class="fas fa-list-ol mr-1 text-secondary"></i> BOM List
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>


<!-- PRODUCTION MANAGEMENT -->
<?php if(menucheck($menuprivilegearray, 20)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseProduction" aria-expanded="false" aria-controls="collapseProduction">
    <div class="nav-link-icon"><i class="fas fa-industry"></i></div>
    Production Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Production"){echo 'show';} ?>" id="collapseProduction" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(checkprivilege($menuprivilegearray, 20, 1)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Production/ProductionEntry'; ?>">
            <i class="fas fa-plus-circle mr-1 text-secondary"></i> Production Entry
        </a>
        <?php } ?>
        
        <?php if(checkprivilege($menuprivilegearray, 21, 2)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Production/ProductionList'; ?>">
            <i class="fas fa-list mr-1 text-secondary"></i>Production List
        </a>
        <?php } ?>
        
   <?php if(checkprivilege($menuprivilegearray, 22, 3)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Production/EmployeeReport'; ?>">
            <i class="fas fa-warehouse mr-1 text-secondary"></i> Report by employee
        </a>
        <?php } ?>

           <?php if(checkprivilege($menuprivilegearray, 23, 4)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Location/Locationmanagement'; ?>">
            <i class="fas fa-map-marker-alt mr-1 text-secondary"></i> Location Management
        <?php } ?>
    </nav>
</div>
<?php } ?>



<?php if(menucheck($menuprivilegearray, 24)==1 || menucheck($menuprivilegearray, 25)==1 || menucheck($menuprivilegearray, 26)==1 || menucheck($menuprivilegearray, 37)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseCustomerInquiry" aria-expanded="false" aria-controls="collapseCustomerInquiry">
    <div class="nav-link-icon"><i class="fas fa-search-dollar"></i></div>
    Customer Inquiry
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu == 'Customerinquiry' || $controllermenu == 'Itemprice' || $controllermenu == 'Approve_inquiries' || $controllermenu == 'Purchase_Orders') { echo 'show'; } ?>" id="collapseCustomerInquiry" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 24) == 1) { ?>
            <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url() . 'Customerinquiry'; ?>">
                <i class="fas fa-plus-circle mr-1 text-secondary"></i> Customer Inquiry Create
            </a>
        <?php } ?>

        <?php if(menucheck($menuprivilegearray, 26) == 1) { ?>
            <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url() . 'Quotation/index'; ?>">
                <i class="fas fa-tag mr-1 text-secondary"></i> Quotation
            </a>
        <?php } ?>

        <?php if(menucheck($menuprivilegearray, 37) == 1) { ?>
            <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url() . 'Purchase_Orders'; ?>">
                <i class="fas fa-shopping-cart mr-1 text-secondary"></i> Purchase Orders
            </a>
        <?php } ?>

    </nav>
</div>
<?php } ?>


<!-- CUSTOMER PRODUCTION ORDER SCHEDULE -->
<?php if(menucheck($menuprivilegearray, 27) == 1) { ?>
    <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url() . 'Customerporder'; ?>">
        <div class="nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
        Customer Delevery Order Schedule
    </a>
<?php } ?>




<!-- DISPATCH MANAGEMENT -->
<?php if(menucheck($menuprivilegearray, 44)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseDispatch" aria-expanded="false" aria-controls="collapseDispatch">
    <div class="nav-link-icon"><i class="fas fa-truck"></i></div>
    Dispatch Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Dispatch"){echo 'show';} ?>" id="collapseDispatch" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(checkprivilege($menuprivilegearray, 42, 1)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Dispatch/NewDispatch'; ?>">
            <i class="fas fa-plus-circle mr-1 text-success"></i> New Dispatch
        </a>
        <?php } ?>
        
        <?php if(checkprivilege($menuprivilegearray, 43, 2)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Dispatch/DispatchList'; ?>">
            <i class="fas fa-list mr-1 text-primary"></i> Dispatch List
        </a>
        <?php } ?>
        
        <!-- Additional dispatch sub-menus can be added here -->
        <?php if(checkprivilege($menuprivilegearray, 45, 3)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Dispatch/DispatchReport'; ?>">
            <i class="fas fa-chart-bar mr-1 text-info"></i> Dispatch Reports
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>
<!-- ============================================= -->

<!-- DISPATCH INVOICE -->
<?php if(menucheck($menuprivilegearray, 38)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseDispatchInvoice" aria-expanded="false" aria-controls="collapseDispatchInvoice">
    <div class="nav-link-icon"><i class="fas fa-file-invoice-dollar"></i></div>
    Dispatch Invoice
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Disinvoice"){echo 'show';} ?>" id="collapseDispatchInvoice" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Disinvoice/NewInvoice'; ?>">
            <i class="fas fa-plus-circle mr-1 text-secondary"></i> New Invoice
        </a>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Disinvoice/InvoiceList'; ?>">
            <i class="fas fa-list mr-1 text-secondary"></i> Invoice List
        </a>
    </nav>
</div>
<?php } ?>

<!-- SUPPPLIER MANAGEMENT -->
<?php if(menucheck($menuprivilegearray, 28)==1 || menucheck($menuprivilegearray, 7)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseSupplier" aria-expanded="false" aria-controls="collapseSupplier">
    <div class="nav-link-icon"><i class="fas fa-truck"></i></div>
    Supplier Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Supplier" || $controllermenu=="Suppliercategory"){echo 'show';} ?>" id="collapseSupplier" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 28)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark <?php if($controllermenu=="Suppliercategory"){echo 'active';} ?>" href="<?php echo base_url().'Suppliercategory/Suppliercategorymanagement'; ?>">
            <i class="fas fa-tags mr-1 text-secondary"></i> Supplier Category
        </a>
        <?php } ?>
        <?php if(menucheck($menuprivilegearray, 7)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark <?php if($controllermenu=="Supplier"){echo 'active';} ?>" href="<?php echo base_url().'Supplier/Suppliermanagement'; ?>">
            <i class="fas fa-industry mr-1 text-secondary"></i> Supplier Management
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>




<!-- CUSTOMER DELIVERY LOCATIONS -->
<?php if(menucheck($menuprivilegearray, 35) == 1) { ?>
    <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url() . 'Cuslocation/CustomerDeliveryLocations'; ?>">
        <div class="nav-link-icon"><i class="fas fa-map-marker-alt"></i></div>
        Customer Delivery Locations
    </a>
<?php } ?>

<!-- ... remaining master data links ... -->
           



<?php if(menucheck($menuprivilegearray, 19)==1){ ?>
<a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Employee/Employeemanagement'; ?>">
    <div class="nav-link-icon"><i class="fas fa-users"></i></div>
    Employee Management
</a>
<?php } ?>


<?php if(menucheck($menuprivilegearray, 16)==1){ ?>
<a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Customer/Customermanagement'; ?>">
    <div class="nav-link-icon"><i class="fas fa-users"></i></div>
    Customer Management
</a>
<?php } ?>

<?php if(menucheck($menuprivilegearray, 13)==1){ ?>
<a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Woodtype/Woodtypemanagement'; ?>">
    <div class="nav-link-icon"><i class="fas fa-tree"></i></div>
    Wood Type Management
</a>
<?php } ?>
<a class="nav-link" href="<?php echo base_url(); ?>Picgrn/PiecesTypeList">
            <div class="nav-link-icon"><i class="fas fa-cubes"></i></div>
            Pieces Type Management
        </a>

<!-- TAX & SS MANAGEMENT -->
<?php if(menucheck($menuprivilegearray, 39)==1 || menucheck($menuprivilegearray, 40)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseTaxSS" aria-expanded="false" aria-controls="collapseTaxSS">
    <div class="nav-link-icon"><i class="fas fa-percentage"></i></div>
    Tax & SS Management
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="Tax"){echo 'show';} ?>" id="collapseTaxSS" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 39)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Tax/TaxManagement'; ?>">
            <i class="fas fa-percentage mr-1 text-secondary"></i> Tax Management
        </a>
        <?php } ?>
        <?php if(menucheck($menuprivilegearray, 40)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Tax/SSManagement'; ?>">
            <i class="fas fa-hand-holding-usd mr-1 text-secondary"></i> SS Management
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>




<!-- STOCK SUMMARY -->
<?php if(menucheck($menuprivilegearray, 18)==1){ ?>
<a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'cusprofile'; ?>">
    <div class="nav-link-icon"><i class="fas fa-cubes"></i></div>
  custormer profile
</a>
<?php } ?> 



<!-- REPORTS -->
<?php if(menucheck($menuprivilegearray, 15)==1 || menucheck($menuprivilegearray, 17)==1){ ?>
<a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseReports" aria-expanded="false" aria-controls="collapseReports">
    <div class="nav-link-icon"><i class="fas fa-chart-bar"></i></div>
    Reports
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse <?php if($controllermenu=="reports" || $controllermenu=="in_out_report"){echo 'show';} ?>" id="collapseReports" data-parent="#accordionSidenav">
    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
        <?php if(menucheck($menuprivilegearray, 15)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'in_out_report'; ?>">
            <i class="fas fa-exchange-alt mr-1 text-secondary"></i> IN OUT Report
        </a>

               
        <?php } ?>
         <?php if(menucheck($menuprivilegearray, 17)==1){ ?>
        <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'payment_check'; ?>">
            <i class="fas fa-money-check-alt mr-1 text-secondary"></i> Payment Check Report
        </a>
        <?php } ?>
    </nav>
</div>
<?php } ?>


            <!-- USER ACCOUNT MANAGEMENT -->
            <?php if(menucheck($menuprivilegearray, 2)==1 || menucheck($menuprivilegearray, 3)==1 || menucheck($menuprivilegearray, 4)==1){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseUser" aria-expanded="false" aria-controls="collapseUser">
                <div class="nav-link-icon"><i class="fas fa-user"></i></div>
                User Management
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($controllermenu=="User"){echo 'show';} ?>" id="collapseUser" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                    <?php if(menucheck($menuprivilegearray, 2)==1){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Useraccount'; ?>">
                        <i class="fas fa-user-circle mr-1 text-secondary"></i> User Account
                    </a>
                    <?php } ?>
                    <?php if(menucheck($menuprivilegearray, 3)==1){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Usertype'; ?>">
                        <i class="fas fa-user-tag mr-1 text-secondary"></i> User Type
                    </a>
                    <?php } ?>
                    <?php if(menucheck($menuprivilegearray, 4)==1){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userprivilege'; ?>">
                        <i class="fas fa-user-shield mr-1 text-secondary"></i> User Privilege
                    </a>
                    <?php } ?>
                </nav>
            </div>
            <?php } ?>


        </div>
    </div>
    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="sidenav-footer-title"><?php echo ucfirst($_SESSION['name']); ?></div>
        </div>
    </div>



           
</nav>