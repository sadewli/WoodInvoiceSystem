<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3 text-center text-lg-left">
                        <h1 class="page-header-title font-weight-light mb-0">
                            <div class="page-header-icon"><i data-feather="user-check"></i></div>
                            <span>User Privilege</span>
                        </h1>
                    </div>
                </div>
            </div>

            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <div class="row">
                            <!-- Left Form -->
                            <div class="col-12 col-md-4 mb-3">
                                <form action="<?php echo base_url() ?>User/Userprivilegeinsertupdate" method="post" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">User</label>
                                        <select class="form-control form-control-sm" name="userlist" id="userlist" required>
                                            <option value="">Select</option>
                                            <?php foreach ($useraccount->result() as $rowuseraccount) { ?>
                                                <option value="<?php echo $rowuseraccount->idtbl_user ?>">
                                                    <?php echo $rowuseraccount->name ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Access Menu</label>
                                        <select class="form-control form-control-sm" name="menulist[]" id="menulist" required multiple>
                                            <?php foreach ($menulist->result() as $rowmenulist) { ?>
                                                <option value="<?php echo $rowmenulist->idtbl_menu_list ?>">
                                                    <?php echo $rowmenulist->menu_name ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="small font-weight-bold">User Privilege</label><br>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" value="1" id="addcheck" name="addcheck">
                                            <label class="custom-control-label" for="addcheck">Add Privilege</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" value="1" id="editcheck" name="editcheck">
                                            <label class="custom-control-label" for="editcheck">Edit Privilege</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" value="1" id="statuscheck" name="statuscheck">
                                            <label class="custom-control-label" for="statuscheck">Status Privilege</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" value="1" id="removecheck" name="removecheck">
                                            <label class="custom-control-label" for="removecheck">Delete Privilege</label>
                                        </div>
                                    </div>

                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add
                                        </button>
                                    </div>

                                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                                    <input type="hidden" name="recordID" id="recordID" value="">
                                </form>
                            </div>

                            <!-- Right Table -->
                            <div class="col-12 col-md-8">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>No</th>
                                                <th>USER</th>
                                                <th>MENU</th>
                                                <th>ADD</th>
                                                <th>EDIT</th>
                                                <th>STATUS</th>
                                                <th>DELETE</th>
                                                <th class="text-right">ACTIONS</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<script>
$(document).ready(function() {
    var addcheck = '<?php echo $addcheck; ?>';
    var editcheck = '<?php echo $editcheck; ?>';
    var statuscheck = '<?php echo $statuscheck; ?>';
    var deletecheck = '<?php echo $deletecheck; ?>';

    $("#menulist").select2();

    $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        "responsive": true,
        "ajax": {
            url: "<?php echo base_url() ?>scripts/userprivilegelist.php",
            type: "POST",
            data: function(d) {
                d.userID = '<?php echo $_SESSION['userid']; ?>';
            }
        },
        "order": [[0, "desc"]],
        "columns": [
            { "data": "idtbl_privilege" },
            { "data": "name" },
            { "data": "menu_name" },
            {
                "data": "can_add",
                "className": "text-center",
                "render": function(data) {
                    return data == 1 ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>';
                }
            },
            {
                "data": "can_edit",
                "className": "text-center",
                "render": function(data) {
                    return data == 1 ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>';
                }
            },
            {
                "data": "can_statuschange",
                "className": "text-center",
                "render": function(data) {
                    return data == 1 ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>';
                }
            },
            {
                "data": "can_remove",
                "className": "text-center",
                "render": function(data) {
                    return data == 1 ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>';
                }
            },
            {
                "data": null,
                "className": "text-right",
                "render": function(data, type, full) {
                    var button = '';
                    button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ' + (editcheck == 0 ? 'd-none' : '') + '" id="' + full['idtbl_privilege'] + '"><i class="fas fa-pen"></i></button>';
                    
                    if (full['status'] == 1) {
                        button += '<a href="<?php echo base_url() ?>User/Userprivilegestatus/' + full['idtbl_privilege'] + '/2" onclick="return deactive_confirm()" class="btn btn-success btn-sm mr-1 ' + (statuscheck == 0 ? 'd-none' : '') + '"><i class="fas fa-check"></i></a>';
                    } else {
                        button += '<a href="<?php echo base_url() ?>User/Userprivilegestatus/' + full['idtbl_privilege'] + '/1" onclick="return active_confirm()" class="btn btn-warning btn-sm mr-1 ' + (statuscheck == 0 ? 'd-none' : '') + '"><i class="fas fa-times"></i></a>';
                    }
                    
                    button += '<a href="<?php echo base_url() ?>User/Userprivilegestatus/' + full['idtbl_privilege'] + '/3" onclick="return delete_confirm()" class="btn btn-danger btn-sm ' + (deletecheck == 0 ? 'd-none' : '') + '"><i class="far fa-trash-alt"></i></a>';
                    
                    return '<div class="btn-group btn-group-sm">'+button+'</div>';
                }
            }
        ],
        "drawCallback": function(settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });

    // Edit Button
    $('#dataTable tbody').on('click', '.btnEdit', function() {
        if (confirm("Are you sure you want to edit this record?")) {
            var id = $(this).attr('id');
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>User/Userprivilegeedit',
                success: function(result) {
                    var obj = JSON.parse(result);
                    $('#recordID').val(obj.id);
                    $('#userlist').val(obj.user);
                    
                    var menulistoption = [];
                    $.each(obj.menu, function(i, item) {
                        menulistoption.push(item.menulistID);
                    });
                    $('#menulist').val(menulistoption).trigger('change');
                    
                    $('#addcheck').prop('checked', obj.add == 1);
                    $('#editcheck').prop('checked', obj.edit == 1);
                    $('#statuscheck').prop('checked', obj.statuschange == 1);
                    $('#removecheck').prop('checked', obj.remove == 1);
                    
                    $('#recordOption').val('2');
                    $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
                }
            });
        }
    });
});

function deactive_confirm() { return confirm("Are you sure you want to deactivate this?"); }
function active_confirm() { return confirm("Are you sure you want to activate this?"); }
function delete_confirm() { return confirm("Are you sure you want to remove this?"); }
</script>
<?php include "include/footer.php"; ?>