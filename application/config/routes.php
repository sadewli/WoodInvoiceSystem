<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
/*$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;*/





$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['customer'] = 'customer/index';
$route['customer/(:any)'] = 'customer/$1';


$route['Suppliermanagement'] = 'Supplier/Suppliermanagement';
$route['Supplierinsertupdate'] = 'Supplier/Supplierinsertupdate';
$route['Supplieredit'] = 'Supplier/Supplieredit';
$route['Supplierstatus/(:num)/(:num)'] = 'Supplier/Supplierstatus/$1/$2';
$route['Newreceival'] = 'Receival/Newreceival';
$route['Receivallist'] = 'Receival/Receivallist';
$route['Generatereceivalnumber'] = 'Receival/Generatereceivalnumber';
$route['Savereceival'] = 'Receival/Savereceival';
$route['Printgrn/(:num)'] = 'Receival/Printgrn/$1';



// Pieces Type Management Routes
$route['Piecesmanagement'] = 'Pieces/Piecesmanagement';
$route['Piecesinsertupdate'] = 'Pieces/Piecesinsertupdate';
$route['Piecesedit'] = 'Pieces/Piecesedit';
$route['Piecesstatus/(:num)/(:num)'] = 'Pieces/Piecesstatus/$1/$2';
$route['Getpiecesdetails'] = 'Pieces/Getpiecesdetails';

// Additional Receival Routes
$route['Getpiecestypes'] = 'Receival/Getpiecestypes';
$route['Woodtypemanagement'] = 'Woodtype/Woodtypemanagement';
$route['Woodtypeinsertupdate'] = 'Woodtype/Woodtypeinsertupdate';
$route['Woodtypeedit'] = 'Woodtype/Woodtypeedit';
$route['Woodtypestatus/(:num)/(:num)'] = 'Woodtype/Woodtypestatus/$1/$2';



$route['Grn/Newgrn'] = 'Grn/Newgrn';
$route['Grn/Grnlist'] = 'Grn/Grnlist';
$route['Grn/Invoicelist'] = 'Grn/Invoicelist';
$route['Grn/Generategrnnnumber'] = 'Grn/Generategrnnnumber';
$route['Grn/Savegrnandinvoice'] = 'Grn/Savegrnandinvoice';
$route['Grn/Calculatecft'] = 'Grn/Calculatecft';
$route['Grn/Viewgrn/(:num)'] = 'Grn/Viewgrn/$1';
$route['Grn/Viewinvoice/(:num)'] = 'Grn/Viewinvoice/$1';

/// Product Pallet Routes
$route['Product/Productpallets'] = 'Product/Productpallets';
$route['Product/Createpallet'] = 'Product/Createpallet';
$route['Product/Availablestock'] = 'Product/Availablestock';
$route['Product/Saveproductpallet'] = 'Product/Saveproductpallet';
$route['Product/Getavailablestockitems'] = 'Product/Getavailablestockitems';
$route['Product/Completepallet/(:num)'] = 'Product/Completepallet/$1';
$route['Product/Confirmcompletepallet'] = 'Product/Confirmcompletepallet';
$route['Product/Viewpallet/(:num)'] = 'Product/Viewpallet/$1';
$route['Product/Cancelpallet/(:num)'] = 'Product/Cancelpallet/$1';
$route['Product/Stockmovement'] = 'Product/Stockmovement';


// Pallet Management Routes
$route['Pallet/Pallettypes'] = 'Pallet/Pallettypes';
$route['Pallet/Createpallettype'] = 'Pallet/Createpallettype';
$route['Pallet/Savepallettype'] = 'Pallet/Savepallettype';
$route['Pallet/Viewpallettype/(:num)'] = 'Pallet/Viewpallettype/$1';
$route['Pallet/Editpallettype/(:num)'] = 'Pallet/Editpallettype/$1';
$route['Pallet/Updatepalletstatus/(:num)/(:num)'] = 'Pallet/Updatepalletstatus/$1/$2';
$route['Pallet/Deletepallettype/(:num)'] = 'Pallet/Deletepallettype/$1';
$route['Pallet/Buildpallet'] = 'Pallet/Buildpallet';
$route['Pallet/Savebuiltpallet'] = 'Pallet/Savebuiltpallet';
$route['Pallet/Palletstock'] = 'Pallet/Palletstock';
$route['Pallet/Viewpalletbom/(:num)'] = 'Pallet/Viewpalletbom/$1';
$route['Pallet/Getavailablewoodpieces'] = 'Pallet/Getavailablewoodpieces';


$route['Pallet/GetPalletDetails/(:num)'] = 'Pallet/GetPalletDetails/$1';
$route['Pallet/GetEditPalletForm/(:num)'] = 'Pallet/GetEditPalletForm/$1';
$route['Pallet/Updatebuiltpallet/(:num)'] = 'Pallet/Updatebuiltpallet/$1';
$route['Pallet/Deletebuiltpallet/(:num)'] = 'Pallet/Deletebuiltpallet/$1';

// Report Routes
$route['reports'] = 'reports/index';
$route['reports/month_end'] = 'reports/month_end_report';
$route['reports/export_pdf'] = 'reports/export_pdf';
$route['reports/get_data'] = 'reports/get_report_data';


$route['glreport'] = 'GLreport';
$route['glreport/get_report_data'] = 'GLreport/get_report_data';
$route['glreport/export_excel'] = 'GLreport/export_excel';
$route['glreport/export_pdf'] = 'GLreport/export_pdf';