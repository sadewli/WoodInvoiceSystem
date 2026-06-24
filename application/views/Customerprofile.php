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
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm p-3">
                    <div class="row mb-3 align-items-center">
                        <!-- Profile Photo -->
                        <div class="col-md-2 text-center">
                            <div class="profile-photo-container mb-2">
                                <img src="<?php echo $customer->photo ? base_url($customer->photo) : base_url('assets/images/default-avatar.png'); ?>" 
                                     class="profile-photo rounded-circle" id="profilePhotoPreview">
                                <input type="file" id="profilePhotoInput" style="display:none;">
                                <div class="overlay" id="uploadOverlay"><i class="fas fa-camera"></i></div>
                            </div>
                            <button class="btn btn-sm btn-primary w-100" id="uploadBtn">Upload Photo</button>
                        </div>
                        <!-- Customer Info -->
                        <div class="col-md-10">
                            <h3><?php echo $customer->customer_name; ?></h3>
                            <p><strong>Code:</strong> <?php echo $customer->customer_code; ?></p>
                            <p><strong>Contact:</strong> <?php echo $customer->contact_person; ?> | <?php echo $customer->phone; ?></p>
                            <p><strong>Address:</strong> <?php echo $customer->address; ?></p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                        <li class="nav-item"><a class="nav-link active" data-tab="inquiries" href="#">Inquiries</a></li>
                        <li class="nav-item"><a class="nav-link" data-tab="deliverylocations" href="#">Delivery Locations</a></li>
                        <li class="nav-item"><a class="nav-link" data-tab="quotations" href="#">Quotations</a></li>
                        <li class="nav-item"><a class="nav-link" data-tab="purchaseorders" href="#">Purchase Orders</a></li>
                        <li class="nav-item"><a class="nav-link" data-tab="dispatches" href="#">Dispatches</a></li>
                        <li class="nav-item"><a class="nav-link" data-tab="financials" href="#">Financials</a></li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content p-3 border border-top-0" id="tabContent">
                        <div id="tabData">Loading...</div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<style>
.profile-photo-container { position: relative; width: 120px; height: 120px; margin:auto; cursor:pointer;}
.profile-photo { width: 120px; height: 120px; object-fit: cover; }
.overlay { position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4); color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%; opacity:0; transition:0.3s; }
.profile-photo-container:hover .overlay { opacity:1; }
</style>

<script>
$(document).ready(function(){
    var customerID = '<?php echo $customer->idtbl_customer_master; ?>';

    // Profile photo upload
    $('#uploadBtn, #uploadOverlay').click(function(){
        $('#profilePhotoInput').click();
    });

    $('#profilePhotoInput').change(function(){
        var file = this.files[0];
        if(file){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#profilePhotoPreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);

            var formData = new FormData();
            formData.append('profile_photo', file);
            formData.append('customerID', customerID);

            $.ajax({
                url: '<?php echo base_url(); ?>Customerprofile/UploadPhoto',
                type: 'POST',
                data: formData,
                contentType:false,
                processData:false,
                dataType: 'json',
                success: function(resp){
                    if(resp.status=='success'){
                        Swal.fire({icon:'success', text:'Photo uploaded!'});
                    } else {
                        Swal.fire({icon:'error', text: resp.message});
                    }
                }
            });
        }
    });

    // Tab switching
    $('#profileTabs a').click(function(e){
        e.preventDefault();
        $('#profileTabs a').removeClass('active');
        $(this).addClass('active');
        loadTab($(this).data('tab'));
    });

    // Load default tab
    loadTab('inquiries');

    function loadTab(tab){
        $('#tabData').html('Loading...');
        $.ajax({
            url: '<?php echo base_url(); ?>Customerprofile/LoadTabData',
            type: 'POST',
            data: { customerID: customerID, tab: tab },
            dataType: 'json',
            success: function(resp){
                if(resp.status=='success'){
                    var html = '<table class="table table-sm table-bordered"><thead><tr>';
                    if(resp.data.length > 0){
                        for(var key in resp.data[0]){
                            html += '<th>'+key+'</th>';
                        }
                        html += '</tr></thead><tbody>';
                        resp.data.forEach(function(row){
                            html += '<tr>';
                            for(var key in row){
                                html += '<td>'+row[key]+'</td>';
                            }
                            html += '</tr>';
                        });
                        html += '</tbody></table>';
                    } else {
                        html = '<p>No records found.</p>';
                    }
                    $('#tabData').html(html);
                } else {
                    $('#tabData').html('<p>Error loading data.</p>');
                }
            }
        });
    }
});
</script>
