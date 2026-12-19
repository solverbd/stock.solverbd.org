<?php




/// manual data  insert route

        // Route::get('purchase-date', 'HomeController@purchase_date_update')->name('purchase-date');
    // Route::get('vat-deduct-report-print', 'HomeController@vat_deduct_reprot_print')->name('vat-deduct-report-print');
    // Route::get('money-reciept-date', 'HomeController@money_reciept_date_update')->name('money-reciept-date');
	///Route::get('data', 'HomeController@data');
    // Route::get('factory_quotation', 'HomeController@factory_quotation');
    // Route::get('author_id', 'HomeController@author_id');
    
    // Route::get('apps_employee_update', 'HomeController@apps_employee_update');
    // Route::get('payment-delivery-update', 'HomeController@payment_delivery_update');
    // Route::get('mmbill-update', 'HomeController@mmbill_update');
    // Route::get('opening_check', 'HomeController@opening_check');
    // Route::post('opening-inverter-price-update', 'HomeController@opening_inverter_price_update')->name('opening-inverter-price-update');
    // Route::get('discount-purchase', 'HomeController@discount_purchase')->name('discount-purchase');
    // Route::post('discount-purchase-update', 'HomeController@discount_purchase_udpate')->name('discount-purchase-update');
    // Route::get('repair_requisition', 'HomeController@repair_requisition');
    // Route::post('repair_requisition_update', 'HomeController@repair_requisition_udpate')->name('repair_requisition_update');
    //  Route::get('foreign_purchases_details','HomeController@foreign_purchases_details');
    
    // Route::get('foreign_purchases', 'HomeController@foreign_purchases');
    // Route::post('foreign_purchases_update', 'HomeController@foreign_purchases_update')->name('foreign_purchases_update');
    
    // Route::get('opening_spare', 'HomeController@opening_spare');
    // Route::post('opening-spare-parts-update', 'HomeController@opening_spare_parts_update')->name('opening-spare-parts-update');
    
    
    // Route::get('other_cost_add', 'HomeController@other_cost_add');
    
    // Route::get('bill_discount', 'HomeController@bill_discount');
    // Route::post('bill_discount_update', 'HomeController@bill_discount_update')->name('bill_discount_update');
    
    //  Route::get('sell_price', 'HomeController@sell_price')->name('sell_price');
    // Route::get('bill_date_update', 'HomeController@bill_date_update');
    //   Route::get('apps_tada_transfer', 'HomeController@apps_tada_transfer');
    // Route::get('apps_cash_req_transfer', 'HomeController@apps_cash_req_transfer');
    // Route::get('apps_schedule_transfer', 'HomeController@apps_schedule_transfer');
    // Route::get('apps_chat_transfer', 'HomeController@apps_chat_transfer');
        //  Route::get('repair_price_update', 'HomeController@repair_price_update');
    // Route::get('sales_return_update', 'HomeController@sales_return_update');
    // Route::get('bill_return_amount', 'HomeController@bill_return_amount');
    // Route::get('money_receipt_update_bank', 'HomeController@money_receipt_update_bank');
    // Route::get('money_receipt_distribution_update_bank', 'HomeController@money_receipt_distribution_update_bank');
    // Route::get('tada_paid', 'HomeController@tada_paid');
    // Route::get('product_update', 'HomeController@product_update');
    // Route::get('apps_factory', 'HomeController@apps_factory');
    // Route::get('requisition_store_from_bill', 'HomeController@requisition_store_from_bill');
    // Route::get('bill_store_for_missing', 'HomeController@bill_store_for_missing');
    // Route::get('challan_store_for_missing', 'HomeController@challan_store_for_missing');   
    // Route::get('apps_user', 'HomeController@apps_user');
    // Route::get('cash_check', 'HomeController@cash_check');
    // Route::get('product-received-report', 'HomeController@product_received_report');
    // Route::get('group_img_update', 'HomeController@group_img_update');
        // Route::get('tada_master_update', 'HomeController@tada_master_update');
    // Route::get('image_upload', 'HomeController@image_upload');
    // Route::get('tada_date_update', 'HomeController@tada_date_update');
    //   Route::get('next_increment', 'HomeController@next_increment');
    // Route::get('actual_cost_update', 'HomeController@actualCostUpdate');
    // Route::get('leave_data_receive', 'HomeController@leave_data_receive');
    // Route::get('no-serial-product', 'HomeController@no_serial_product')->name('no-serial-product');
    // Route::get('manual_requisition', 'HomeController@manual_requisition')->name('manual_requisition');
    
    // Route::get('no-serial-product', 'HomeController@no_serial_product')->name('no-serial-product');
    // Route::post('no-serial-details', 'HomeController@no_serial_details')->name('no-serial-details');
    // Route::get('serial-generate/{lot_no}', 'HomeController@serial_generate')->name('serial-generate');
    // Route::get('manual-serial-view/{lot_no}', 'HomeController@manual_serial_view')->name('manual-serial-view');
    
    // Route::get('no-serial-product', 'HomeController@no_serial_product')->name('no-serial-product');
    // Route::post('no-serial-details', 'HomeController@no_serial_details')->name('no-serial-details');
    // Route::get('serial-generate', 'HomeController@serial_generate')->name('serial-generate');
    // Route::get('manual-serial-view/{lot_no}', 'HomeController@manual_serial_view')->name('manual-serial-view');
    // Route::get('manual-serial-print', 'HomeController@manual_serial_print')->name('manual-serial-print');

    // Route::get('secret_key', 'HomeController@secret_key')->name('secret_key');
    // Route::get('tada_schedule_udpate', 'HomeController@tada_schedule_udpate')->name('tada_schedule_udpate');
    // Route::get('night_holiday_bill', 'HomeController@night_holiday_bill')->name('night_holiday_bill');
        // Route::get('cash_update', 'HomeController@cash_update');
        // Route::get('chat_time', 'HomeController@chat_time');
        // Route::get('cash_status', 'HomeController@cash_status');
    // Route::get('cash-due-update-now', 'HomeController@cashDueUpdate');
    // Route::get('schedule-time', 'HomeController@ScheduleTime');
    // Route::get('qut-date', 'HomeController@qutDate');
    // Route::get('firenotification', 'HomeController@firenotification');
    // Route::get('serialChallanUpdate', 'HomeController@serialChallanUpdate');
    // Route::get('investment-update','HomeController@investment');
    // Route::get('overtime','HomeController@overtime');
/// route for data insert manually end







Auth::routes();
    
Route::group(['middleware'=>'userStatus'], function(){
    Route::get('/', 'HomeController@index')->name('.');
    Route::get('/error', 'HomeController@error')->name('error');
    Route::post('notification_msg', 'HomeController@notification_msg')->name('notification_msg');
    Route::post('pending_report', 'HomeController@pending_report')->name('pending_report');
    Route::post('pending_report_approve', 'HomeController@pending_report_approve')->name('pending_report_approve');
    Route::post('product-reorder-check', 'HomeController@product_reorder_check')->name('product-reorder-check');
    
    
    
    	/// dashboard summery report route start
    Route::group(['as'=>'dashboard.', 'prefix'=>'dashboard/', 'middleware'=>'auth'], function(){
    	Route::get('pending-money-collect', 'HomeController@pending_money_collect')->name('pending-money-collect');
    	Route::get('pending-money-check', 'HomeController@pending_money_check')->name('pending-money-check');
    	Route::get('pending-money-authorized', 'HomeController@pending_money_authorized')->name('pending-money-authorized');
    	Route::get('pending-money-author-unlock', 'HomeController@pending_money_author_unlock')->name('pending-money-author-unlock');
    	Route::get('tax-token-expired-details', 'HomeController@tax_token_expired_details')->name('tax-token-expired-details');
    	Route::get('salary-increment-pending-employee', 'HomeController@salary_increment_pending')->name('salary-increment-pending-employee');
    	Route::post('salary-increment-notifi-dismiss', 'HomeController@salary_increment_notifi_dismiss')->name('salary-increment-notifi-dismiss');
    	Route::get('purchase-cash-requisition', 'HomeController@purchase_cash_requisition')->name('purchase-cash-requisition');
    	Route::post('purchase-details', 'HomeController@purchase_details')->name('purchase-details');
    	Route::post('purchase-notification-dismiss', 'HomeController@purchase_notification_dismiss')->name('purchase-notification-dismiss');
    	Route::get('employee-schedule-report', 'HomeController@employee_schedule_report')->name('employee-schedule-report');
    	Route::post('schedule-chat-details', 'HomeController@schedule_chat_details')->name('schedule-chat-details');
    });
    	//// dashboard summery report route end
    
    
    
    	/// notification controller start
    Route::group(['as'=>'notification.', 'namespace'=>'Notification', 'prefix'=>'notification/', 'middleware'=>'auth'], function(){
    	Route::get('check_no/{id}', 'MsgNotificationController@receipt_show')->name('check_no');
    	Route::post('receipt_update/{id}', 'MsgNotificationController@receipt_update')->name('receipt_update');
    });
    	//// notification controller end
    	
    	
    	
    	/// setting route start
    Route::group(['as'=>'setting.', 'namespace'=>'Setting', 'prefix'=>'setting/', 'middleware'=>'auth'], function(){
    	Route::get('company', 'SettingController@company')->name('company');
    	
            // bank account route start
    	Route::get('bank', 'SettingController@bank')->name('bank');
    	Route::post('bank-store', 'SettingController@bank_store')->name('bank-store');
    	Route::post('bank-edit', 'SettingController@bank_edit')->name('bank-edit');
    	Route::put('bank-update', 'SettingController@bank_update')->name('bank-update');
    	Route::post('bank-delete', 'SettingController@bank_delete')->name('bank-delete');
    	   // bank account route end
    	
    	
    		//Mobile Banking Account start
    	Route::get('mobile-banking-account', 'MobileController@mobile_banking_account')->name('mobile-banking-account');
    	Route::post('mobile-banking-store', 'MobileController@mobile_banking_store')->name('mobile-banking-store');
    	Route::post('mobile-banking-edit', 'MobileController@mobile_banking_edit')->name('mobile-banking-edit');
    	Route::put('mobile-banking-update', 'MobileController@mobile_banking_update')->name('mobile-banking-update');
    	Route::post('mobile-banking-delete', 'MobileController@mobile_banking_delete')->name('mobile-banking-delete');
    	// mobile banking account route end
    	
    	
    });
    	//// setting route end
    
    
    	
    	
    
    	///// profile route 
    Route::group(['namespace'=>'profile','as'=>'profile.'],function(){
    
    	Route::post('profile/image-update','ProfileSetupController@image_update')->name('user.image_update');
    	Route::get('profile/{id}','ProfileSetupController@index')->name('index');	
    	Route::post('/password-update/{id}','passwordChangeController@password_update')->name('password_update');
    
    });
    
    
    
    		// supplier route
    Route::group(['prefix'=>'supplier/','namespace'=>'supplier','as'=>'supplier.'],function(){
    
    	Route::get('','supplierController@index')->name('index');
    	Route::get('create','supplierController@create')->name('create');
    	Route::post('store','supplierController@store')->name('store');
    	Route::get('image-upload/{id}', 'supplierController@imageUpload');
    	Route::post('image-upload','supplierController@imageStore')->name('image_upload');
    	Route::post('active','supplierController@active')->name('active');
    	Route::post('deactive','supplierController@deactive')->name('deactive');
    	Route::get('edit/{id}','supplierController@edit')->name('edit');
    	Route::post('update/{id}','supplierController@update')->name('update');
    	Route::post('select-city','supplierController@select_city')->name('select-city');
    	Route::post('search','supplierController@search');
    	Route::post('details','supplierController@details');
    	Route::post('image-update','supplierController@imageUpdate')->name('image_update');
    	Route::post('select-category','supplierController@select_category')->name('select-category');
    	
    		// supplier category route
    	Route::post('supplier-category','SupplierCategoryController@supplier_category')->name('supplier-category');
    	Route::post('category-supplier','SupplierCategoryController@category_supplier')->name('category-supplier');
    	Route::get('ajaxdata/getdata','SupplierCategoryController@getdata')->name('ajaxdata.getdata');
    	Route::get('supplier-category','SupplierCategoryController@index')->name('supplier-category');
    	Route::post('category-name-check','SupplierCategoryController@category_name_check')->name('category-name-check');
    	Route::post('category-store','SupplierCategoryController@category_store')->name('category-store');
    	Route::post('category-edit','SupplierCategoryController@category_edit')->name('category-edit');
    	Route::post('category-update','SupplierCategoryController@category_update')->name('category-update');
    	Route::post('category-delete','SupplierCategoryController@category_delete')->name('category-delete');
    
    });
    
    
    
    //***********************product ********************************************
    
    Route::group(['as'=> 'product.', 'namespace'=> 'Product', 'prefix'=> 'product'], function(){
    
    	//------type---------
    	Route::get('utility', 'productUtilityController@index')->name('utility');
    	Route::get('type', 'productUtilityController@type_index')->name('type');
    	Route::post('type_check', 'productUtilityController@type_check')->name('type.check');
    	Route::post('type', 'productUtilityController@type_store')->name('type.store');
    	Route::post('type_edit', 'productUtilityController@type_edit')->name('type.edit');
    	Route::post('type_update', 'productUtilityController@type_update')->name('type.update');
    	Route::post('type_delete', 'productUtilityController@type_delete')->name('type.delete');
    	Route::get('type/inactive{type_id}', 'productUtilityController@inactive')->name('type.inactive');
    	Route::get('type/active{type_id}', 'productUtilityController@active')->name('type.active');
    	Route::post('searchType', 'productUtilityController@searchType')->name('searchType');
    
    	//-----brand---------
    	Route::get('brand', 'brandController@product_brand')->name('brand');
    	Route::post('brand', 'brandController@brand_store')->name('brand.store');
    	Route::post('brand_check', 'brandController@brand_check')->name('brand.check');
    	Route::post('brand_edit', 'brandController@brand_edit')->name('brand.edit');
    	Route::post('brand_update', 'brandController@brand_update')->name('brand.update');
    	Route::post('brand_delete', 'brandController@brand_delete')->name('brand.delete');
    	Route::get('brand/inactive/{brand_id}', 'brandController@inactive')->name('brand.inactive');
    	Route::get('brand/active/{brand_id}', 'brandController@active')->name('brand.active');
    	Route::post('searchBrand', 'brandController@searchBrand')->name('searchBrand');
    
    	//-----category-----
    	Route::get('category', 'categoryController@category')->name('category');
    	Route::post('category', 'categoryController@category_store')->name('category.store');
    	Route::post('category_check', 'categoryController@category_check')->name('category.check');
    	Route::post('category_edit', 'categoryController@category_edit')->name('category.edit');
    	Route::post('category_update', 'categoryController@category_update')->name('category.update');
    	Route::post('category_delete', 'categoryController@category_delete')->name('category.delete');
    	Route::get('category/inactive/{category_id}', 'categoryController@inactive')->name('category.inactive');
    	Route::get('category/active/{category_id}', 'categoryController@active')->name('category.active');
    	Route::Post('searchCategory', 'categoryController@searchCategory')->name('searchCategory');
    
    
    	//-------sub category--------
    
    	Route::get('subcategory', 'subCategoryController@subcategory')->name('subcategory');
    	Route::post('category_search', 'subCategoryController@category_search')->name('category.search');
    	Route::post('category_input', 'subCategoryController@category_input')->name('category.input');
    	Route::post('subcategory', 'subCategoryController@subcategory_store')->name('subcategory.store');
    	Route::post('subcategory_check', 'subCategoryController@subcategory_check')->name('subcategory.check');
    	Route::post('subcategory_edit', 'subCategoryController@subcategory_edit')->name('subcategory.edit');
    	Route::post('subcategory_update', 'subCategoryController@subcategory_update')->name('subcategory.update');
    	Route::post('subcategory_delete', 'subCategoryController@subcategory_delete')->name('subcategory.delete');
    
    	Route::get('subcategory/inactive/{subcategory_id}', 'subCategoryController@Inactive')->name('subcategory.inactive');
    
    	Route::get('subcategory/active/{subcategory_id}', 'subCategoryController@active')->name('subcategory.active');
    
    	Route::post('searchSubcategory', 'subCategoryController@searchSubcategory')->name('searchSubcategory');
    
    	
    
    	//------product------------
    
    	Route::get('all', 'productController@index')->name('all');
    	Route::get('add', 'productController@product_add')->name('add');
    	Route::post('name_check', 'productController@name_check')->name('name.check');
    	Route::post('subcategory_search', 'productController@subcategory_search')->name('subcategory.search');
    
    
    			///// product store route
    	Route::post('select_category', 'productController@select_category')->name('select_category');
    	Route::post('add', 'productController@product_store')->name('store');
    	Route::get('Inactive/{product_id}', 'productController@Inactive')->name('Inactive');
    	Route::get('active/{product_id}', 'productController@active')->name('active');
    
    	Route::get('view/{product_id}', 'productController@product_view')->name('view');
    	Route::get('edit/{product_id}', 'productController@product_edit')->name('edit');
    
    	Route::post('update', 'productController@product_update')->name('update');
    
    	Route::post('opneing_productope', 'productController@subcategory_select')->name('subcategory.select');
    	Route::post('delete', 'productController@product_delete')->name('delete');
    	Route::get('searchProduct/{product}', 'productController@searchProduct')->name('searchProduct');
    
    
    	Route::post('sub_category_select', 'productController@select_subcategory')->name('sub_category_select');
    	Route::post('product_brand_select', 'productController@product_brand_select')->name('product_brand_select');
    	Route::post('brand_select', 'productController@brand_select')->name('brand_select');
    	Route::post('create_id', 'productController@create_id')->name('create_id');
    
    	
    		/// stock route
    	Route::get('stock','productController@stock')->name('stock');
    	Route::post('stock_details','productController@stock_details')->name('stock_details');
    	Route::post('damge_submit','productController@damge_submit')->name('damge_submit');
    	Route::post('product_location','productController@product_location')->name('product_location');
    	
    
    		//// opening stock route
    	Route::get('opening-stock','OpeningStockController@index_ddd')->name('opening_stock');
    	Route::post('opening_product/search','OpeningStockController@search')->name('opening_product.search');
    	Route::post('opening_product/store','OpeningStockController@store')->name('opening_product.store');
    	Route::post('product_search', 'OpeningStockController@product_search')->name('product_search');
    	Route::post('add_product', 'OpeningStockController@add_product')->name('add_product');
    	Route::post('remove', 'OpeningStockController@remove')->name('remove');
    	Route::get('cancel/all', 'OpeningStockController@cancel')->name('cancel.all');
    	Route::post('supplier_master/data', 'OpeningStockController@supplier_master')->name('supplier_master.data');
    	Route::post('stock_search','OpeningStockController@stock_search')->name('stock_search');
    	Route::post('opening_buyproduct_sear','OpeningStockController@opening_buyproduct_sear')->name('opening_buyproduct_sear');
    	Route::post('select_room','OpeningStockController@select_room')->name('select_room');
    	Route::post('select_rack','OpeningStockController@select_rack')->name('select_rack');
    
    
    	/// new stock route
    	Route::get('new_stock', 'NewStockController@create')->name('new_stock');
    	Route::post('new_buyproduct_sear', 'NewStockController@new_buyproduct_sear')->name('new_buyproduct_sear');
    	Route::post('product_add_cart', 'NewStockController@product_add_cart')->name('product_add_cart');
    	Route::post('warehouse_select', 'NewStockController@warehouse_select')->name('warehouse_select');
    	Route::get('cart_reset', 'NewStockController@cart_reset')->name('cart_reset');
    	Route::post('edit_product', 'NewStockController@edit_product')->name('edit_product');
    	Route::post('product_update_cart', 'NewStockController@product_update_cart')->name('product_update_cart');
    	Route::post('new_product_search', 'NewStockController@new_product_search')->name('new_product_search');
    	Route::post('purchase_submit', 'NewStockController@purchase_submit')->name('purchase_submit');
    	Route::post('invoice_search', 'NewStockController@invoice_search')->name('invoice_search');
    	Route::post('invocie_product_search', 'NewStockController@invocie_product_search')->name('invocie_product_search');
    	Route::post('product_invoice_update', 'NewStockController@product_invoice_update')->name('product_invoice_update');
    
    	Route::post('product_invoice_delete', 'NewStockController@product_invoice_delete')->name('product_invoice_delete');
    	Route::post('clear_all', 'NewStockController@clear_all')->name('clear_all');
    
    
    
    	Route::get('price', 'productController@price')->name('price');
    	Route::post('save_price', 'productController@save_price')->name('save_price');
    
    });
    
    //***********************end product *****************************************
    
    
    Route::group(['as'=>'opening-stock.', 'namespace'=>'New_stock', 'prefix'=>'opening-stock', 'middleware'=>'auth'], function(){
    	Route::get('/','OpeningStockController@index_ddd')->name('create');
    	Route::post('/search','OpeningStockController@search')->name('search');
    	Route::post('/store','OpeningStockController@store')->name('store');
    	Route::post('product-search', 'OpeningStockController@product_search')->name('product_search');
    	Route::post('add_product', 'OpeningStockController@add_product')->name('add_product');
    	Route::post('remove', 'OpeningStockController@remove')->name('remove');
    	Route::get('cancel/all', 'OpeningStockController@cancel')->name('cancel.all');
    	Route::post('supplier_master/data', 'OpeningStockController@supplier_master')->name('supplier_master.data');
    	Route::post('stock_search','OpeningStockController@stock_search')->name('stock_search');
    	Route::post('opening_buyproduct_sear','OpeningStockController@opening_buyproduct_sear')->name('opening_buyproduct_sear');
    	Route::post('select_room','OpeningStockController@select_room')->name('select_room');
    	Route::post('select_rack','OpeningStockController@select_rack')->name('select_rack');
    });
    
    
    	// new purchase route start
    Route::group(['as'=>'purchase.', 'namespace'=>'New_stock', 'prefix'=>'purchase/', 'middleware'=>'auth'], function(){
    	// local purchase route
    	Route::get('local-purchase', 'PurchaseController@local_purchase')->name('local-purchase');
    	Route::post('local-store', 'PurchaseController@local_store')->name('local-store');
    	Route::post('local-update', 'PurchaseController@local_update')->name('local-update');
    	Route::post('local-delete', 'PurchaseController@local_delete')->name('local-delete');
    	Route::post('product-search', 'PurchaseController@product_search')->name('product-search');
    	Route::post('product-add-local-cart', 'PurchaseController@product_add_local_cart')->name('product-add-local-cart');
    	Route::post('local-cart-edit', 'PurchaseController@local_cart_edit')->name('local-cart-edit');
    	Route::post('local-cart-update', 'PurchaseController@local_cart_update')->name('local-cart-update');
    	Route::post('local-cart-clear', 'PurchaseController@local_cart_clear')->name('local-cart-clear');
    	Route::post('requisition-type', 'PurchaseController@requisition_type')->name('requisition-type');
    
    	Route::post('lot-no-searcch', 'PurchaseController@lot_no_searcch')->name('lot-no-searcch');
    	Route::post('invoice-product-details', 'PurchaseController@invoice_product_details')->name('invoice-product-details');
    
    
    		// foreign purchase route
    	Route::get('foreign-purchase', 'PurchaseController@foreign_purchase')->name('foreign-purchase');
    	Route::post('foreign-store', 'PurchaseController@foreign_store')->name('foreign-store');
    	Route::post('foreign-update', 'PurchaseController@foreign_update')->name('foreign-update');
    	Route::post('foreign-delete', 'PurchaseController@foreign_delete')->name('foreign-delete');
    	Route::post('foreign-product-search', 'PurchaseController@foreign_product_search')->name('foreign-product-search');
    	Route::post('product-add-foreign-cart', 'PurchaseController@product_add_foreign_cart')->name('product-add-foreign-cart');
    	Route::post('foreign-cart-edit', 'PurchaseController@foreign_cart_edit')->name('foreign-cart-edit');
    	Route::post('foreign-cart-update', 'PurchaseController@foreign_cart_update')->name('foreign-cart-update');
    	Route::post('foreign-cart-clear', 'PurchaseController@foreign_cart_clear')->name('foreign-cart-clear');
    	Route::post('foreign-invoice-product-details', 'PurchaseController@foreign_invoice_product_details')->name('foreign-invoice-product-details');
    
    
    	// warranty/repair/damage stock in route
    	Route::get('warranty-repair', 'PurchaseController@warranty_repair')->name('warranty-repair');
    	Route::post('warranty-repair-store', 'PurchaseController@warranty_repair_store')->name('warranty-repair-store');
    	Route::post('warranty-repair-update', 'PurchaseController@warranty_repair_update')->name('warranty-repair-update');
    	Route::post('warranty-repair-delete', 'PurchaseController@warranty_repair_delete')->name('warranty-repair-delete');
    	Route::post('warranty-repair-product-search', 'PurchaseController@warranty_repair_product_search')->name('warranty-repair-product-search');
    	Route::post('product-add-warranty-repair-cart', 'PurchaseController@product_add_warranty_repair_cart')->name('product-add-warranty-repair-cart');
    	Route::post('warranty-repair-cart-edit', 'PurchaseController@warranty_repair_cart_edit')->name('warranty-repair-cart-edit');
    	Route::post('warranty-repair-cart-update', 'PurchaseController@warranty_repair_cart_update')->name('warranty-repair-cart-update');
    	Route::post('warranty-repair-cart-clear', 'PurchaseController@warranty_repair_cart_clear')->name('warranty-repair-cart-clear');
    	Route::post('warranty-repair-invoice-product-details', 'PurchaseController@warranty_repair_invoice_product_details')->name('warranty-repair-invoice-product-details');
    
    	// purchase supplier invoice check route start
    	Route::post('supplier-invoice-check', 'PurchaseController@supplier_invoice_check')->name('supplier-invoice-check');
    	Route::post('edit-supplier-invoice-check', 'PurchaseController@edit_supplier_invoice_check')->name('edit-supplier-invoice-check');
    	// purchase supplier invoice check route end
    	
    	// purchase requisition amount details route
    	Route::get('requisition-amount/{req_id}/{lot_no}','PurchaseController@requisitionAmount');
    
    });
    	// new stock/purchase/repair/opening route end
    
    
    //-------------------------supplier due -----------------------------------------------
    Route::get('supplier/due/paid', 'SupplierDewController@supplier_paid')->name('supplier.due.paid');
    Route::post('supplier/due/paid', 'SupplierDewController@supplier_paid_store')->name('supplier.duepaid.store');
    Route::post('check_due_amount', 'SupplierDewController@check_due_amount');
    
    //-------------------------supplier due -----------------------------------------------
    
    
    /* Start Employee Utility Route */
    Route::get('employee', 'employee\EmployeeUtilityController@index')->name('employee');
    
    /* Start Department Route*/
    Route::get('departments', 'employee\DepartmentController@index')->name('departments');
    Route::post('create-department', 'employee\DepartmentController@Create')->name('create.department');
    Route::post('update-department', 'employee\DepartmentController@Update')->name('update.department');
    Route::post('delete-department', 'employee\DepartmentController@Delete')->name('delete.department');
    Route::post('department_name_check', 'employee\DepartmentController@nameCheck')->name('department_name_check');
    Route::post('active-department/{id}', 'employee\DepartmentController@Active')->name('active.department');
    Route::post('inactive-department/{id}', 'employee\DepartmentController@Inactive')->name('inactive.department');
    
    /* Start Blood Group Route */
    Route::get('blood-group', 'employee\BloodGroupController@index')->name('blood.group');
    Route::post('add-blood-group', 'employee\BloodGroupController@Create')->name('add.blood.group');
    Route::post('update-blood-group', 'employee\BloodGroupController@Update')->name('update.blood.group');
    Route::post('delete-blood-group', 'employee\BloodGroupController@Delete')->name('delete.blood.group');
    Route::post('blood-name-check', 'employee\BloodGroupController@nameCheck')->name('blood.name.check');
    Route::get('active-blood/{id}', 'employee\BloodGroupController@Active')->name('active.blood');
    Route::get('inactive-blood/{id}', 'employee\BloodGroupController@Inactive')->name('inactive.blood');
    
    /* Start Designation Group Route */
    Route::get('designation', 'employee\DesignationController@index')->name('designation');
    Route::post('add-designation', 'employee\DesignationController@Create')->name('add.designation');
    Route::post('update-designation', 'employee\DesignationController@Update')->name('update.designation');
    Route::post('delete-designation', 'employee\DesignationController@Delete')->name('delete.designation');
    Route::post('designation-name-check', 'employee\DesignationController@nameCheck')->name('designation.name.check');
    Route::get('active-designation/{id}', 'employee\DesignationController@Active')->name('active.designation');
    Route::get('inactive-designation/{id}', 'employee\DesignationController@Inactive')->name('inactive.designation');
    
    /* Start Designation Group Route */
    Route::get('gender', 'employee\GenderController@index')->name('gender');
    Route::post('add-gender', 'employee\GenderController@Create')->name('add.gender');
    Route::post('update-gender', 'employee\GenderController@Update')->name('update.gender');
    Route::post('delete-gender', 'employee\GenderController@Delete')->name('delete.gender');
    Route::post('gender-name-check', 'employee\GenderController@nameCheck')->name('gender.name.check');
    Route::get('active-gender/{id}', 'employee\GenderController@Active')->name('active.gender');
    Route::get('inactive-gender/{id}', 'employee\GenderController@Inactive')->name('inactive.gender');
    
    /* Start Nationality Group Route */
    Route::get('nationality', 'employee\NationalitieController@index')->name('nationality');
    Route::post('add-nationality', 'employee\NationalitieController@Create')->name('add.nationality');
    Route::post('update-nationality', 'employee\NationalitieController@Update')->name('update.nationality');
    Route::post('delete-nationality', 'employee\NationalitieController@Delete')->name('delete.nationality');
    Route::post('nationality-name-check', 'employee\NationalitieController@nameCheck')->name('nationality.name.check');
    Route::get('active-nationality/{id}', 'employee\NationalitieController@Active')->name('active.nationality');
    Route::get('inactive-nationality/{id}', 'employee\NationalitieController@Inactive')->name('inactive.nationality');
    
    /* Start Marital Group Route */
    Route::get('marital', 'employee\MaritalController@index')->name('marital');
    Route::post('add-marital', 'employee\MaritalController@Create')->name('add.marital');
    Route::post('update-marital', 'employee\MaritalController@Update')->name('update.marital');
    Route::post('delete-marital', 'employee\MaritalController@Delete')->name('delete.marital');
    Route::post('marital-name-check', 'employee\MaritalController@nameCheck')->name('marital.name.check');
    Route::get('active-marital/{id}', 'employee\MaritalController@Active')->name('active.marital');
    Route::get('inactive-marital/{id}', 'employee\MaritalController@Inactive')->name('inactive.marital');
    
    /* Start Religion Group Route */
    Route::get('religion', 'employee\ReligionController@Index')->name('religion');
    Route::post('add-religion', 'employee\ReligionController@Create')->name('add.religion');
    Route::post('update-religion', 'employee\ReligionController@Update')->name('update.religion');
    Route::post('delete-religion', 'employee\ReligionController@Delete')->name('delete.religion');
    Route::post('religion-name-check', 'employee\ReligionController@nameCheck')->name('religion.name.check');
    Route::get('active-religion/{id}', 'employee\ReligionController@Active')->name('active.religion');
    Route::get('inactive-religion/{id}', 'employee\ReligionController@Inactive')->name('inactive.religion');
    
    /* Start Employee Registration Route */
    Route::get('registration','employee\EmpRegistrationController@Index')->name('registration');
    Route::post('emp-registration','employee\EmpRegistrationController@Create')->name('emp.registration');
    Route::get('image-upload-field/{id}','employee\EmpRegistrationController@UploadField')->name('image.upload.field');
    Route::post('emp-image-upload', 'employee\EmpRegistrationController@ImageUpload')->name('emp.image.upload');
    Route::get('edit-employee/{id}', 'employee\EmpRegistrationController@Edit')->name('edit.employee');
    Route::post('update-employee/{id}', 'employee\EmpRegistrationController@Update')->name('update.employee');
    Route::post('active-employee/{id}', 'employee\EmpRegistrationController@Active')->name('active-employee');
    Route::post('inactive-employee/{id}', 'employee\EmpRegistrationController@Inactive')->name('inactive-employee');
    Route::post('search-employee', 'employee\EmpRegistrationController@Search')->name('search.employee');
    Route::post('update-employee-image', 'employee\EmpRegistrationController@ImageUpdate')->name('update.employee.image');
    
    
    /* Start All Employee Route */
    Route::get('all-employee', 'employee\AllEmployeeController@Index')->name('all.employee');
    Route::get('details-employee/{id}', 'employee\AllEmployeeController@Details')->name('details-employee');
    
    Route::get('employee/role-setup/{id}','employee\AllEmployeeController@employeeRoleSetup')->name('employee.role_setup');
    Route::post('employee/role-submit/{id}','employee\AllEmployeeController@employeeRoleSubmit')->name('employee.role.submit');
    
    Route::post('employe/role-deactive','employee\AllEmployeeController@employeeRoleDeative')->name('employee_deactive_role');
    Route::post('employe/role-active','employee\AllEmployeeController@employeeRoleActive')->name('employee_active_role');
    
    Route::post('employee/search','employee\AllEmployeeController@employeeSearch');
    Route::get('employee/employee_print','employee\AllEmployeeController@employee_print')->name('employee.employee_print');
    
    		//   user role route start
    Route::get('user/all_user', 'employee\EmployeeRoleController@all_user')->name('user.all_user');
    Route::get('user/active/{id}', 'employee\EmployeeRoleController@active')->name('user.active');
    Route::get('user/inactive/{id}', 'employee\EmployeeRoleController@inactive')->name('user.inactive');
    Route::get('user/edit/{id}', 'employee\EmployeeRoleController@edit')->name('user.edit');
    Route::post('user_role/update/{id}', 'employee\EmployeeRoleController@update')->name('user_role.update');
    	// user role route  end
    
    
    
    
    	// client route  start	
    Route::group(['as'=>'client.', 'namespace'=>'Client', 'prefix'=>'client/', 'middleware'=>'auth'], function(){
    	Route::post('search_client','ClientController@search_client')->name('search_client');
    	Route::post('client_edit/{id}','ClientController@update')->name('client_edit');
    	Route::post('client_delete/{id}','ClientController@destroy')->name('client_delete');
    	
    	
    	
    	Route::get('client-group','ClientController@client_group')->name('client-group');
    	Route::post('group_store','ClientController@group_store')->name('group_store');
    	Route::post('group_update','ClientController@group_update')->name('group_update');
    	Route::post('group_delete','ClientController@group_delete')->name('group_delete');
    	Route::post('group_details','ClientController@group_details')->name('group_details');
    
    });
    
    Route::resource('client','Client\ClientController')->middleware('auth');
    	// client route  end
    
    
    		/// quotation route start
    Route::group(['as'=>'quotation.', 'namespace'=>'Quotation', 'prefix'=>'quotation/', 'middleware'=>'auth'], function(){
    	Route::get('create','QuotationController@create')->name('create');	
    	Route::post('search_bill_product','QuotationController@search_bill_product')->name('search_bill_product');
    	Route::post('single_product_search','QuotationController@single_product_search')->name('single_product_search');
    	Route::post('product_add_cart','QuotationController@product_add_cart')->name('product_add_cart');
    	Route::post('product_edit','QuotationController@product_edit')->name('product_edit');
    	Route::post('product_cart_update','QuotationController@product_cart_update')->name('product_cart_update');
    	Route::post('customer_info','QuotationController@customer_info')->name('customer_info');
    	Route::post('quotation_submit','QuotationController@quotation_submit')->name('quotation_submit');
    	Route::post('request-quotation-store','QuotationController@request_quotation_store')->name('request-quotation-store');
    	Route::post('quotation_update','QuotationController@quotation_update')->name('quotation_update');
    	Route::post('quotation_select','QuotationController@quotation_select')->name('quotation_select');
    	Route::post('quotation_product','QuotationController@quotation_product')->name('quotation_product');
    	Route::post('quotation_delete','QuotationController@quotation_delete')->name('quotation_delete');
    	Route::post('quotation_delete_submit','QuotationController@quotation_delete_submit')->name('quotation_delete_submit');
    	Route::post('clear_all','QuotationController@clear_all')->name('clear_all');
    	Route::post('request-quotation-select','QuotationController@request_quotation_select')->name('request-quotation-select');
    	Route::post('request-quotation-product','QuotationController@request_quotation_product')->name('request-quotation-product');
    	
    	
    			// manual quotation
    	Route::get('manual-quotation-create','ManualQuotationController@manual_quotationcreate')->name('manual-quotation-create');
    	Route::post('search_manual_product','ManualQuotationController@search_manual_product')->name('search_manual_product');
    	Route::post('mproduct_add_cart','ManualQuotationController@product_add_cart')->name('mproduct_add_cart');
    	Route::post('mproduct_edit','ManualQuotationController@product_edit')->name('mproduct_edit');
    	Route::post('mproduct_cart_update','ManualQuotationController@product_cart_update')->name('mproduct_cart_update');
    	Route::post('mcustomer_info','ManualQuotationController@customer_info')->name('mcustomer_info');
    	Route::post('mquotation_submit','ManualQuotationController@quotation_submit')->name('mquotation_submit');
    	Route::post('mquotation_update','ManualQuotationController@quotation_update')->name('mquotation_update');
    	Route::post('mquotation_select','ManualQuotationController@quotation_select')->name('mquotation_select');
    	Route::post('mquotation_product','ManualQuotationController@quotation_product')->name('mquotation_product');
    	Route::post('mquotation_delete','ManualQuotationController@quotation_delete')->name('mquotation_delete');
    	Route::post('mquotation_delete_submit','ManualQuotationController@quotation_delete_submit')->name('mquotation_delete_submit');
    	Route::post('mclear_all','ManualQuotationController@clear_all')->name('mclear_all');
    	
    
    });
    		/// quotation route end
    
    
    			/// requisition route start
    Route::group(['as'=>'requisition.', 'namespace'=>'Requisition', 'prefix'=>'requisition/', 'middleware'=>'auth'], function(){
    	Route::get('create','RequisitionController@create')->name('create');
    	Route::post('search-product','RequisitionController@search_product')->name('search-product');
    	Route::post('single-product-search','RequisitionController@single_product_search')->name('single-product-search');
    	Route::post('product-add-cart','RequisitionController@product_add_cart')->name('product-add-cart');
    	Route::post('product-edit','RequisitionController@product_edit')->name('product-edit');
    	Route::post('product-remove','RequisitionController@product_remove')->name('product-remove');
    	Route::post('product-cart-update','RequisitionController@product_cart_update')->name('product-cart-update');
    	Route::post('customer-info','RequisitionController@customer_info')->name('customer-info');
    	Route::post('requisition-submit','RequisitionController@requisition_submit')->name('requisition-submit');
    	Route::post('requisition-update','RequisitionController@requisition_update')->name('requisition-update');
    	Route::post('requisition-select','RequisitionController@requisition_select')->name('requisition-select');
    	Route::post('requisition-product','RequisitionController@requisition_product')->name('requisition-product');
    	Route::post('requisition-delete','RequisitionController@requisition_delete')->name('requisition-delete');
    	Route::post('requisition-delete-submit','RequisitionController@requisition_delete_submit')->name('requisition-delete-submit');
    	Route::post('quotation-select','RequisitionController@quotation_select')->name('quotation-select');
    	Route::post('quotation-product','RequisitionController@quotation_product')->name('quotation-product');	
    	Route::post('clear-all','RequisitionController@clear_all')->name('clear-all');
    });
    		/// requisition route end
    
    
    
    		/// bill route start
    Route::group(['as'=>'bill.', 'namespace'=>'Bill', 'prefix'=>'bill/', 'middleware'=>'auth'], function(){
    	Route::get('create','BillController@create')->name('create');
    	Route::post('sales_return_amount','BillController@sales_return_amount')->name('sales_return_amount');
    	Route::post('requisition_select','BillController@requisition_select')->name('requisition_select');
    	Route::post('bill_select','BillController@bill_select')->name('bill_select');
    	Route::post('requisition_product','BillController@requisition_product')->name('requisition_product');
    	Route::post('bill_product','BillController@bill_product')->name('bill_product');
    	Route::post('challan_product','BillController@challan_product')->name('challan_product');
    	Route::post('dbill_product','BillController@dbill_product')->name('dbill_product');
    	Route::post('product_serial_select','BillController@product_serial_select')->name('product_serial_select');
    	Route::post('product_location','BillController@product_location')->name('product_location');
    
    	Route::post('select_room','BillController@select_room')->name('select_room');
    	Route::post('select_rack','BillController@select_rack')->name('select_rack');
    	Route::post('bill_submit','BillController@bill_submit')->name('bill_submit');
    	Route::post('bill-update','BillController@bill_update')->name('bill-update');
    	Route::post('bill-delete','BillController@bill_delete')->name('bill-delete');
    	Route::post('challan-update','BillController@challan_update')->name('challan-update');
    	Route::post('challan-delete','BillController@challan_delete')->name('challan-delete');
    	Route::post('check_location_valid','BillController@check_location_valid')->name('check_location_valid');
    
    	Route::post('clear_all','BillController@clear_all')->name('clear_all');
    	Route::post('previous_price','BillController@previous_price')->name('previous_price');
    	Route::post('product-add-warranty-card','BillController@product_add_warranty_card')->name('product-add-warranty-card');
    	Route::post('product-search','BillController@product_search')->name('product-search');
    	Route::post('warranty-product-delete','BillController@warranty_product_delete')->name('warranty-product-delete');
    	Route::post('type-machines','BillController@type_machines')->name('type-machines');
    	
    	Route::get('manual_bill','BillController@manual_bill')->name('manual_bill');
    	Route::post('bill_products','BillController@bill_products')->name('bill_products');
    	Route::post('manual_requisition_product','BillController@manual_requisition_product')->name('manual_requisition_product');
    	Route::post('manual_bill_submit','BillController@manual_bill_submit')->name('manual_bill_submit');
    	Route::post('manual_bill_update','BillController@manual_bill_update')->name('manual_bill_update');
    	Route::post('manual_bill_delete','BillController@manual_bill_delete')->name('manual_bill_delete');
    	Route::post('manual_bill_product','BillController@manual_bill_product')->name('manual_bill_product');
    
    	Route::post('product-serial-add','BillController@product_serial_add')->name('product-serial-add');
    	Route::post('product-location-add','BillController@product_location_add')->name('product-location-add');
    	Route::post('stock-serial-qty','BillController@stock_serial_qty')->name('stock-serial-qty');
    	
    });
    	/// bill route end
    	
    		
    		
    		
    		
    		/// workshop challan route start
    Route::group(['as'=>'workshop-challan.', 'namespace'=>'Workshop', 'prefix'=>'workshop-challan/', 'middleware'=>'auth'], function(){
    	Route::get('create','WorkshopController@create')->name('create');
    	Route::post('search-workshop-product','WorkshopController@search_workshop_product')->name('search-workshop-product');
    	Route::post('product-add-cart','WorkshopController@product_add_cart')->name('product-add-cart');
    	Route::post('store','WorkshopController@store')->name('store');
    	Route::post('product-edit','WorkshopController@product_edit')->name('product-edit');
    	Route::post('product-remove','WorkshopController@product_remove')->name('product-remove');
    	Route::post('product-cart-update','WorkshopController@product_cart_update')->name('product-cart-update');
    	Route::post('workshop-challan-select','WorkshopController@workshop_challan_select')->name('workshop-challan-select');
    	Route::post('workshop_product','WorkshopController@workshop_product')->name('workshop_product');
    	Route::post('workshop-challan-update','WorkshopController@workshop_challan_update')->name('workshop-challan-update');
    
    
    	Route::post('workshop_delete_submit','WorkshopController@workshop_delete_submit')->name('workshop_delete_submit');
    	Route::post('search_bill_product','WorkshopController@search_bill_product')->name('search_bill_product');
    	Route::post('single_product_search','WorkshopController@single_product_search')->name('single_product_search');
    	Route::post('customer_info','WorkshopController@customer_info')->name('customer_info');
    	Route::post('workshop_select','WorkshopController@workshop_select')->name('workshop_select');
    	
    	Route::post('workshop_product_delete','WorkshopController@workshop_product_delete')->name('workshop_product_delete');
    	Route::post('clear-all','WorkshopController@clear_all')->name('clear-all');
    	
    	
    	
    			//  product receive
    	Route::get('product-receive/{id}','WorkshopController@product_receive')->name('product-receive');
    	Route::post('workshop-challan-serial', 'WorkshopController@workshop_challan_serial')->name('workshop-challan-serial');
    	Route::post('stock-serial-qty', 'WorkshopController@stock_serial_qty')->name('stock-serial-qty');
    	Route::post('product-serial-add', 'WorkshopController@product_serial_add')->name('product-serial-add');
    	Route::post('received-store/{id}', 'WorkshopController@received_store')->name('received-store');
    
    	
    });
    		/// workshop challan route end
    
    
    		/// workshop bill route start
    // Route::group(['as'=>'workshop-bill.', 'namespace'=>'Workshop', 'prefix'=>'workshop-bill/', 'middleware'=>'auth'], function(){
    // 	Route::get('create','WorkshopBillController@bill_create')->name('create');
    // 	Route::post('store','WorkshopBillController@store')->name('store');
    // 	Route::post('challan','WorkshopBillController@challan')->name('challan');
    // 	Route::get('edit/{id}','WorkshopBillController@edit')->name('edit');
    // 	Route::put('update/{id}','WorkshopBillController@update')->name('update');
    // 	Route::post('delete','WorkshopBillController@delete')->name('delete');
    // 	Route::post('challan-product','WorkshopBillController@challan_product')->name('challan-product');
    // 	Route::post('bill-check','WorkshopBillController@bill_check')->name('bill-check');
    // });
    
    
    Route::group(['as'=>'workshop-bill.', 'namespace'=>'Workshop', 'prefix'=>'workshop-bill/', 'middleware'=>'auth'], function(){
    	Route::get('create','WorkshopBillController@bill_create')->name('create');
    	Route::post('store','WorkshopBillController@store')->name('store');
    	Route::post('challan','WorkshopBillController@challan')->name('challan');
    	Route::get('edit/{id}','WorkshopBillController@edit')->name('edit');
    	Route::put('update/{id}','WorkshopBillController@update')->name('update');
    	Route::post('delete','WorkshopBillController@delete')->name('delete');
    	Route::post('challan-product','WorkshopBillController@challan_product')->name('challan-product');
    	Route::post('bill-check','WorkshopBillController@bill_check')->name('bill-check');
    	Route::post('search-product','WorkshopBillController@search_product')->name('search-product');
    	Route::post('product-add-cart','WorkshopBillController@product_add_cart')->name('product-add-cart');
    	Route::post('product-edit','WorkshopBillController@product_edit')->name('product-edit');
    	Route::post('product_cart_update','WorkshopBillController@product_cart_update')->name('product_cart_update');
    });
    		/// workshop bill route end
    		
    		
    
    		
            //// money receipt route start
    Route::group(['as'=>'money_receipt.', 'namespace'=>'Money_receipt', 'prefix'=>'money_receipt/', 'middleware'=>'auth'], function(){
    	Route::get('create','Money_receiptController@create')->name('create');
    	Route::post('bill_select','Money_receiptController@bill_select')->name('bill_select');
    	Route::post('receipt_submit','Money_receiptController@receipt_submit')->name('receipt_submit');
    	Route::post('receipt_select','Money_receiptController@receipt_select')->name('receipt_select');
    	Route::post('receipt_detail','Money_receiptController@receipt_detail')->name('receipt_detail');
    	Route::post('receipt_update','Money_receiptController@receipt_update')->name('receipt_update');
    	Route::post('dreceipt_details','Money_receiptController@dreceipt_details')->name('dreceipt_details');
    	Route::post('receipt_delete','Money_receiptController@receipt_delete')->name('receipt_delete');
    	Route::post('bill_details','Money_receiptController@bill_details')->name('bill_details');
    
    });
            /// money receipt route end
            
    
    		/// supplier payment route start
    Route::group(['as'=>'supplier-payment.', 'namespace'=>'supplier', 'prefix'=>'supplier-payment/', 'middleware'=>'auth'], function(){
    	Route::get('create','SupplierPaymentController@create')->name('create');
    	Route::post('bill-select','SupplierPaymentController@bill_select')->name('bill-select');
    	Route::post('receipt_submit','SupplierPaymentController@receipt_submit')->name('receipt_submit');
    	Route::post('receipt_select','SupplierPaymentController@receipt_select')->name('receipt_select');
    	Route::post('receipt_detail','SupplierPaymentController@receipt_detail')->name('receipt_detail');
    	Route::post('receipt_update','SupplierPaymentController@receipt_update')->name('receipt_update');
    	Route::post('receipt_delete','SupplierPaymentController@receipt_delete')->name('receipt_delete');
    });
    		/// supplier payment route end
       
       
       
     
    		/// workshop payment route start
    Route::group(['as'=>'workshop-payment.', 'namespace'=>'Workshop', 'prefix'=>'workshop-payment/', 'middleware'=>'auth'], function(){
    	Route::get('create','WorkshopPaymentController@create')->name('create');
    	Route::post('bill-select','WorkshopPaymentController@bill_select')->name('bill-select');
    	Route::post('store','WorkshopPaymentController@store')->name('store');
    
    	Route::post('receipt-select','WorkshopPaymentController@receipt_select')->name('receipt-select');
    	Route::post('receipt-detail','WorkshopPaymentController@receipt_detail')->name('receipt-detail');
    	Route::post('receipt-update','WorkshopPaymentController@receipt_update')->name('receipt-update');
    	Route::post('dreceipt-details','WorkshopPaymentController@dreceipt_details')->name('dreceipt-details');
    	Route::post('receipt-delete','WorkshopPaymentController@receipt_delete')->name('receipt-delete');
    	Route::post('bill-details','WorkshopPaymentController@bill_details')->name('bill-details');
    
    });
    		/// workshop payment route end
    		
    		
     	// investment route
	Route::get('investment/info/{emp_id}','InvestmentController@investmentInfo');
	Route::put('investment/lock/{id}','InvestmentController@lock')->name('investment.lock');
	Route::put('investment/unlock/{id}','InvestmentController@unlock')->name('investment.unlock');
	Route::get('investment/filter/{emp_id?}','InvestmentController@filter')->name('investment.filter');
	Route::get('investment/profit-distribution','InvestmentController@profitDistribution')->name('investment.profit-distribution');
	Route::post('investment/profit-distribution.store','InvestmentController@profitDistributionStore')->name('investment.profit-distribution.store');
	Route::get('investment/profit-report','InvestmentController@profitReport')->name('investment.profit-report');
	Route::get('investment/profit-detail/{emp_id}','InvestmentController@profitDetail')->name('investment.profit-detail');
	Route::get('investment/profit-payment','InvestmentController@profitPayment')->name('investment.profit-payment');
	Route::get('investment/pending-profit/{emp_id}','InvestmentController@pendingProfit')->name('investment.pendingProfit');
	Route::post('investment/profit-payment/store','InvestmentController@profitPaymentStore')->name('investment.profit-payment.store');
	Route::get('investment/profit-payment/report','InvestmentController@profitPaymentReport')->name('investment.profit-payment.report');
	Route::get('investment/profit-payment/report/filter/{emp_id?}','InvestmentController@profitPaymentReportFilter')->name('investment.profit-payment.report.filter');
	Route::get('investment/profit-payment/edit/{id}','InvestmentController@profitPaymentEdit')->name('investment.profit-payment.edit');
	Route::put('investment/profit-payment/update/{id}','InvestmentController@profitPaymentUpdate')->name('investment.profit-payment.update');
	Route::get('investment/profit-payment/show/{id}','InvestmentController@profitPaymentShow')->name('investment.profit-payment.show');
	Route::delete('investment/profit-payment/destroy/{id}','InvestmentController@profitPaymentDestroy')->name('investment.profit-payment.destroy');
	Route::put('investment/profit-payment/lock/{id}','InvestmentController@profitPaymentLock')->name('investment.profit-payment.lock');
	Route::put('investment/profit-payment/unlock/{id}','InvestmentController@profitPaymentUnlock')->name('investment.profit-payment.unlock');
	Route::resource('investment','InvestmentController');  
    
    
    
    		///all car route start
    Route::group(['as'=>'car.', 'namespace'=>'Car', 'prefix'=>'car/', 'middleware'=>'auth'], function(){
    		// car route start here
    	Route::get('add-report','CarController@add_report')->name('add-report');
    	Route::post('store','CarController@car_store')->name('store');
    	Route::post('car-edit','CarController@car_edit')->name('car-edit');
    	Route::put('update','CarController@car_update')->name('update');
    		// car route end here
    
    
    		// cylinder test route start here
    	Route::group(['as'=>'cylinder-test.', 'prefix'=>'cylinder-test/'], function(){
    		Route::get('add-report','CarController@cylinder_test_add_report')->name('add-report');
    		Route::post('store','CarController@cylinder_test_store')->name('store');
    		Route::post('edit','CarController@cylinder_test_edit')->name('edit');
    		Route::post('update','CarController@cylinder_test_update')->name('update');
    	});
    		// cylinder test route end here
    
    		// tax token route start here
    	Route::group(['as'=>'tax-token.', 'prefix'=>'tax-token/'], function(){
    		Route::get('add-report','CarController@tax_token_add_report')->name('add-report');
    		Route::post('store','CarController@tax_token_store')->name('store');
    		Route::post('details','CarController@tax_token_details')->name('details');
    		Route::post('edit','CarController@tax_token_edit')->name('edit');
    		Route::post('update','CarController@tax_token_update')->name('update');
    	});
    		// tax token route end here
    
    		// insurance route start here
    	Route::group(['as'=>'insurance.', 'prefix'=>'insurance/'], function(){
    		Route::get('add-report','CarController@insurance_add_report')->name('add-report');
    		Route::post('store','CarController@insurance_store')->name('store');
    		Route::post('details','CarController@insurance_details')->name('details');
    		Route::post('edit','CarController@insurance_edit')->name('edit');
    		Route::post('update','CarController@insurance_update')->name('update');
    	});
    		// insurance route end here
    
    });   
             
       
       
       
    		/// bad debt route start
    Route::group(['as'=>'bad-debt.', 'namespace'=>'Money_receipt', 'prefix'=>'bad-debt', 'middleware'=>'auth'], function(){
    	Route::get('/','BadDebtController@index')->name('index');
    	Route::post('/received-bill-details','BadDebtController@received_bill_details')->name('received-bill-details');
    });
    	// bad debt route end
            
    
    
    
    	/// warehouse route start
    Route::group(['as'=>'warehouse.', 'namespace'=>'Warehouse', 'prefix'=>'warehouse/', 'middleware'=>'auth'], function(){
    	Route::get('{id}/rooms','WarehouseController@house_details')->name('rooms');
    	Route::post('house_edit','WarehouseController@house_edit')->name('house_edit');
    	Route::post('house_update','WarehouseController@house_update')->name('house_update');
    	Route::post('room_store','WarehouseController@room_store')->name('room_store');
    	Route::get('room-details/{house_no}/{room_no}','WarehouseController@room_details')->name('room-details');
    	Route::post('rack_store','WarehouseController@rack_store')->name('rack_store');
    	Route::post('rack_select','WarehouseController@rack_select')->name('rack_select');
    });
    	
    Route::resource('warehouse','Warehouse\WarehouseController')->middleware('auth');
    
    	// warehouse route  end
    
    
    
    
    	/// report route  start
    Route::group(['as'=>'report.', 'namespace'=>'Report','prefix'=>'report/', 'middleware'=>'auth'],function(){
    
    
    		// stock reqport start
    	Route::get('stock_report', 'StockReportController@stock_report')->name('stock_report');
    	Route::post('product_location', 'StockReportController@product_location')->name('product_location');
    	Route::post('product_serial', 'StockReportController@product_serial')->name('product_serial');
    	Route::get('stock_details', 'StockReportController@stock_details')->name('stock_details');
    	Route::post('category_wise_print', 'StockReportController@category_wise_print')->name('category_wise_print');
    	Route::post('stock-product-search', 'StockReportController@stock_product_search')->name('stock-product-search');
    	Route::post('stock-product-serial-search', 'StockReportController@stock_product_serial_search')->name('stock-product-serial-search');
    	Route::post('stock-search-category-wise', 'StockReportController@stock_search_category_wise')->name('stock-search-category-wise');
    	Route::post('stock-product-price', 'StockReportController@stock_product_price')->name('stock-product-price');
    	Route::get('subcategory-brand-select/{type_id}/{category_id}','StockReportController@categoryBrandSelect');
    		// stock report end
    
    
    
    
    		/// client report start
    	Route::get('client_report', 'ReportController@client_report')->name('client_report');
    	Route::get('client_report_details', 'ReportController@client_report_details')->name('client_report_details');
    		/// client reprot end
    
    
    
    			/// requisition report start
    	Route::get('requisition_report', 'RequisitionReportController@requisition_report')->name('requisition_report');
    	Route::get('requisition_details/{id}', 'RequisitionReportController@requisition_details')->name('requisition_details');
    	Route::post('print_requsition_check', 'RequisitionReportController@print_requsition_check')->name('print_requsition_check');
    	Route::post('print_requisition_count', 'RequisitionReportController@print_requisition_count')->name('print_requisition_count');
    	Route::post('requisition_show', 'RequisitionReportController@requisition_show')->name('requisition_show');	
    	Route::post('requisition_search', 'RequisitionReportController@requisition_search')->name('requisition_search');
    	Route::post('workorder-requisition-search', 'RequisitionReportController@searchByPo')->name('workorder-requisition-search');
    	Route::post('requisition-unlock', 'RequisitionReportController@requisition_unlock')->name('requisition-unlock');
    	Route::post('requisition-lock', 'RequisitionReportController@requisition_lock')->name('requisition-lock');	
    		/// requisition report end
    
    
    
    		/// quotation report start
    	Route::get('quotation_report', 'QuotationReportController@quotation_report')->name('quotation_report');
    	Route::get('quotation_details/{id}', 'QuotationReportController@quotation_details')->name('quotation_details');
    	Route::post('print_quotation_check', 'QuotationReportController@print_quotation_check')->name('print_quotation_check');
    	Route::post('print_quotation_count', 'QuotationReportController@print_quotation_count')->name('print_quotation_count');
    	Route::post('quotation_show', 'QuotationReportController@quotation_show')->name('quotation_show');
    	Route::post('quotation_search', 'QuotationReportController@quotation_searchf')->name('quotation_search');
    	Route::post('quotation-unlock', 'QuotationReportController@quotation_unlock')->name('quotation-unlock');
    	Route::post('quotation-lock', 'QuotationReportController@quotation_lock')->name('quotation-lock');
    	Route::post('quotation-document-upload', 'QuotationReportController@documentUpload')->name('quotation-document-upload');
    		/// quotation report end
    
    
    
    
    		/// bill report start
    	Route::get('bill_report', 'BillReportController@bill_report')->name('bill_report');
    	Route::get('bill-print/{bill_no}/{carried_by}', 'BillReportController@bill_print')->name('bill-print');
    	Route::post('print-bill-check', 'BillReportController@print_bill_check')->name('print-bill-check');
    	Route::post('bill-document-upload', 'BillReportController@bill_document_upload')->name('bill-document-upload');
    	Route::post('print_bill_count', 'BillReportController@print_bill_count')->name('print_bill_count');
    	Route::post('bill_show', 'BillReportController@bill_show')->name('bill_show');
    	Route::post('bill_wise_billresult', 'BillReportController@bill_wise_billresult')->name('bill_wise_billresult');
    	Route::post('date_wise_billresult', 'BillReportController@date_wise_billresult')->name('date_wise_billresult');
    	Route::post('datechange_wise_billresult', 'BillReportController@datechange_wise_billresult')->name('datechange_wise_billresult');
    	Route::post('client_wise_billresult', 'BillReportController@client_wise_billresult')->name('client_wise_billresult');
    	Route::post('bill_product_search', 'BillReportController@bill_product_search')->name('bill_product_search');
    	Route::post('bill_product_serial', 'BillReportController@bill_product_serial')->name('bill_product_serial');
    	Route::post('bill_factory_search', 'BillReportController@bill_factory_search')->name('bill_factory_search');
    	Route::post('bill-lock', 'BillReportController@bill_lock')->name('bill-lock');
    	Route::post('bill-unlock', 'BillReportController@bill_unlock')->name('bill-unlock');
    	Route::post('bill-search-with-po', 'BillReportController@bill_search_with_po')->name('bill-search-with-po');
    			//// bill report end
    
    
    			/// challan report start
    	Route::get('challan_report', 'ChallanReportController@challan_report')->name('challan_report');
    	Route::get('challan-print/{challan_no}/{carried_by}', 'ChallanReportController@challan_print')->name('challan-print');
    	Route::post('print_challan_check', 'ChallanReportController@print_challan_check')->name('print_challan_check');	
    	Route::post('print_challan_count', 'ChallanReportController@print_challan_count')->name('print_challan_count');
    	Route::post('challan-document-upload', 'ChallanReportController@challan_document_upload')->name('challan-document-upload');
    	Route::post('challan_show', 'ChallanReportController@challan_show')->name('challan_show');
    	Route::post('challan_product_search', 'ChallanReportController@challan_product_search')->name('challan_product_search');
    	Route::post('challan_product_serial', 'ChallanReportController@challan_product_serial')->name('challan_product_serial');
    	Route::post('challan-search-with-po', 'ChallanReportController@challan_search_with_po')->name('challan-search-with-po');
    	Route::post('challan_factory_search', 'ChallanReportController@challan_factory_search')->name('challan_factory_search');
    	Route::get('warranty-challan-report', 'ChallanReportController@warranty_challan_report')->name('warranty-challan-report');
    	Route::post('warranty-challan-filter', 'ChallanReportController@warranty_challan_filter')->name('warranty-challan-filter');
    	Route::post('warranty-challan-report-print', 'ChallanReportController@warranty_challan_report_print')->name('warranty-challan-report-print');
    	Route::post('challan-lock', 'ChallanReportController@challan_lock')->name('challan-lock');
    	Route::post('challan-unlock', 'ChallanReportController@challan_unlock')->name('challan-unlock');	
    		//// challan report end
    			
    			
    			
    			///  workshop challan report start
    	Route::get('workshop-challan-report', 'WorkshopChallanReportController@challan_report')->name('workshop-challan-report');
    	Route::post('workshop-challan-check', 'WorkshopChallanReportController@challan_check')->name('workshop-challan-check');	
    	Route::get('workshop-challan-print/{id}', 'WorkshopChallanReportController@challan_print')->name('workshop-challan-print');
    	Route::post('workshop-challan-details', 'WorkshopChallanReportController@challan_details')->name('workshop-challan-details');
    	Route::post('workshop-challan-print-count', 'WorkshopChallanReportController@challan_print_count')->name('workshop-challan-print-count');
    
    	Route::post('workshop-challan-unlock', 'WorkshopChallanReportController@challan_unlock')->name('workshop-challan-unlock');
    	Route::post('workshop-challan-lock', 'WorkshopChallanReportController@challan_lock')->name('workshop-challan-lock');
    	Route::post('workshop-challan-supplier', 'WorkshopChallanReportController@supplier_search')->name('workshop-challan-supplier');
    	Route::post('workshop-challan-product-serial', 'WorkshopChallanReportController@product_serial')->name('workshop-challan-product-serial');
    	Route::post('workshop-challan-product-search', 'WorkshopChallanReportController@product_search')->name('workshop-challan-product-search');
    
    	Route::post('workshop-product-receive', 'WorkshopChallanReportController@product_receive')->name('workshop-product-receive');
    			//// workshop  challan report end
    			
    
    
    
    
    			///  workshop bill report start
    	Route::get('workshop-bill-report', 'WorkshopBillReportController@bill_report')->name('workshop-bill-report');
    	Route::post('workshop-bill-unlock', 'WorkshopBillReportController@bill_unlock')->name('workshop-bill-unlock');
    	Route::post('workshop-bill-lock', 'WorkshopBillReportController@bill_lock')->name('workshop-bill-lock');
    	Route::post('workshop-bill-show', 'WorkshopBillReportController@bill_show')->name('workshop-bill-show');
    	Route::post('workshop-bill-search', 'WorkshopBillReportController@bill_search')->name('workshop-bill-search');
    	Route::post('workshop-bill-edit-check', 'WorkshopBillReportController@bill_edit_check')->name('workshop-bill-edit-check');
    			//// workshop  bill report end
    
    
    
    
    
    
    			/// money receipt report start
    	Route::get('money_receipt_report', 'MoneyReceiptReportController@money_receipt_report')->name('money_receipt_report');
    	Route::get('money_receipt_print/{id}', 'MoneyReceiptReportController@money_receipt_print')->name('money_receipt_print');
    	Route::get('money_receipt_details/{id}/{factory}', 'MoneyReceiptReportController@money_receipt_print')->name('money_receipt_details');
    	Route::post('print_receipt_count', 'MoneyReceiptReportController@print_receipt_count')->name('print_receipt_count');
    	Route::post('receipt_details', 'MoneyReceiptReportController@receipt_details')->name('receipt_details');
    	Route::post('money_receipt_check', 'MoneyReceiptReportController@money_receipt_check')->name('money_receipt_check');	
    	Route::post('money-receipt-lock', 'MoneyReceiptReportController@money_receipt_lock')->name('money-receipt-lock');	
    	Route::post('money-receipt-unlock', 'MoneyReceiptReportController@money_receipt_unlock')->name('money-receipt-unlock');	
    	Route::post('money-receipt-search', 'MoneyReceiptReportController@money_receipt_search')->name('money-receipt-search');	
    	Route::get('all-money-receipt-print/{from_date}/{to_date}', 'MoneyReceiptReportController@all_money_receipt_print')->name('all-money-receipt-print');	
    	
    	Route::get('vat-bad-deduct-print', 'MoneyReceiptReportController@vat_bad_deduct_print')->name('vat-bad-deduct-print');	
    
    			//// money receipt report end
    
    
    			/// money receipt distribution report start
    	Route::get('money-receipt-distribution', 'MoneyReceiptReportController@money_receipt_distribution')->name('money-receipt-distribution');
    	Route::post('money-receipt-distribution-details', 'MoneyReceiptReportController@distribution_details')->name('money-receipt-distribution-details');
    	Route::get('money-receipt-distribution-edit/{id}', 'MoneyReceiptReportController@money_receipt_distribution_edit')->name('money-receipt-distribution-edit');
    	Route::put('money-receipt-distribution-update/{id}', 'MoneyReceiptReportController@money_receipt_distribution_update')->name('money-receipt-distribution-update');
    	Route::post('money-distribution-search', 'MoneyReceiptReportController@money_distribution_search')->name('money-distribution-search');
    	Route::post('money-distribution-pdf-report', 'MoneyReceiptReportController@money_distribution_pdf_report')->name('money-distribution-pdf-report');
    			//// money receipt distribution report end
    
    			/// workshop payment report start
    	Route::get('workshop-payment-report', 'WorkshopPaymentReportController@payment_report')->name('workshop-payment-report');
    	Route::post('workshop-payment-search', 'WorkshopPaymentReportController@payment_search')->name('workshop-payment-search');
    	Route::post('workshop-payment-details', 'WorkshopPaymentReportController@payment_details')->name('workshop-payment-details');
    	Route::post('workshop-payment-check', 'WorkshopPaymentReportController@payment_check')->name('workshop-payment-check');	
    	Route::get('workshop-payment-receipt-print/{id}', 'WorkshopPaymentReportController@payment_print')->name('workshop-payment-receipt-print');	
    			//// workshop payment report end
    			
    			
    	
    		// supplier report start
    	Route::get('supplier_report', 'ReportController@supplier_report')->name('supplier_report');
    	Route::get('supplier_report_details', 'ReportController@supplier_report_details')->name('supplier_report_details');
    		// supplier reprot end
    
    
    	
    	
    	
    			/// sales return report start
    	Route::get('sales_return_report', 'SalesReturnReportController@sales_return_report')->name('sales_return_report');
    	Route::post('sales_return_details', 'SalesReturnReportController@sales_return_details')->name('sales_return_details');
    	
    	Route::post('sales_return_product_search', 'SalesReturnReportController@sales_return_product_search')->name('sales_return_product_search');
    	Route::post('sales_return_product_serial', 'SalesReturnReportController@sales_return_product_serial')->name('sales_return_product_serial');
    	Route::post('sales_return_factory_search', 'SalesReturnReportController@sales_return_factory_search')->name('sales_return_factory_search');
    			/// sales return report end
    
    
    
    			///purchase report start
    	Route::get('invoice_report', 'PurchaseReportController@invoice_report')->name('invoice_report');
    	Route::post('invoice_product_location', 'PurchaseReportController@invoice_product_location')->name('invoice_product_location');
    	Route::post('print_purchase_check', 'PurchaseReportController@print_purchase_check')->name('print_purchase_check');
    	Route::get('purchase-print/{id}', 'PurchaseReportController@purchase_print')->name('purchase-print');
    	Route::post('print_purchase_count', 'PurchaseReportController@print_purchase_count')->name('print_purchase_count');
    	Route::post('purchase-details', 'PurchaseReportController@purchase_details')->name('purchase-details');
    	Route::post('purchase-report-search', 'PurchaseReportController@purchase_report_search')->name('purchase-report-search');
    	Route::post('purchase-lock', 'PurchaseReportController@purchase_lock')->name('purchase-lock');
        Route::post('purchase-unlock', 'PurchaseReportController@purchase_unlock')->name('purchase-unlock');
        Route::post('invoice-upload', 'PurchaseReportController@invoice_upload')->name('invoice-upload');
    		//// purchase report end
    
    
    
    		//// purchase return report start
    	Route::get('purchase_return_report', 'ReportController@purchase_return_report')->name('purchase_return_report');
    	Route::post('purchase_return_show', 'ReportController@purchase_return_show')->name('purchase_return_show');
    	Route::post('print_pur_return_check', 'ReportController@print_pur_return_check')->name('print_pur_return_check');
    	Route::get('purchase_return_details/{id}', 'ReportController@purchase_return_details')->name('purchase_return_details');
    	Route::post('print_purchase_return_count', 'ReportController@print_purchase_return_count')->name('print_purchase_return_count');
    			// purchase return report end
    
    
    
    
    
    			// pending bill report start
    	Route::post('category_wise_search', 'PendingBillController@category_wise_search')->name('category_wise_search');
    	Route::get('pending_bill_report/{days}', 'PendingBillController@pending_bill_report')->name('pending_bill_report');
    	Route::post('pending_bill_details', 'PendingBillController@pending_bill_details')->name('pending_bill_details');
    	Route::post('pending_bill_search', 'PendingBillController@pending_bill_search')->name('pending_bill_search');
    	Route::get('print_old_pending_bill', 'PendingBillController@print_old_pending_bill')->name('print_old_pending_bill');
    	Route::post('pending_sing_bill_details', 'PendingBillController@pending_sing_bill_details')->name('pending_sing_bill_details');
    	Route::get('pending_bill_print/{id}', 'PendingBillController@pending_bill_print')->name('pending_bill_print');
    	Route::post('pending-bill-printall', 'PendingBillController@pending_bill_printall')->name('pending-bill-printall');
    	
        Route::post('bad-debt-store', 'PendingBillController@bad_debt_store')->name('bad-debt-store');
    
    			// pending bill report end
    			
    			
    					//// repair / damage stock report start
    	Route::get('repair_stock_report', 'RepairReportController@repair_stock_report')->name('repair_stock_report');
    	Route::get('repair_stock_details/{lot_no}', 'RepairReportController@repair_stock_details')->name('repair_stock_details');
    	Route::post('repair_details', 'RepairReportController@repair_details')->name('repair_details');
    	Route::post('repair-search', 'RepairReportController@repair_search')->name('repair-search');
    		/// repair  / damage stock report end
    		
    		
    		
    		
    		
    		
    		
    		// sales report start
    	Route::get('sales-report', 'SalesReportController@sales_report')->name('sales-report');
    	Route::post('sales-report-search', 'SalesReportController@sales_report_search')->name('sales-report-search');
    	Route::post('sales-report-print', 'SalesReportController@sales_report_print')->name('product-sales-report-print');
    		// sales report end
    
    
    		// supplier due report start
    	Route::get('supplier-due-report', 'SupplierReportController@supplier_due_report')->name('supplier-due-report');
    	Route::post('supplier-due-search', 'SupplierReportController@supplier_due_search')->name('supplier-due-search');
    	Route::post('supplier-due-details', 'SupplierReportController@supplier_due_details')->name('supplier-due-details');
    	Route::get('supplier-due-report-print', 'SupplierReportController@print_all_due_report')->name('supplier-due-report-print');
    	Route::get('pending-bill-report-print', 'ReportController@pending_bill_report_print')->name('pending-bill-report-print');
    
    		// supplier due report end
    
    
    		// supplier payment report start
    	Route::get('supplier-payment-report', 'SupplierReportController@supplier_payment_report')->name('supplier-payment-report');
    	Route::post('supplier-payment-search', 'SupplierReportController@supplier_payment_search')->name('supplier-payment-search');
    	Route::post('payment-details', 'SupplierReportController@payment_details')->name('payment-details');
    	Route::post('supplier-payment-check', 'SupplierReportController@supplier_payment_check')->name('supplier-payment-check');
    	Route::get('supplier-payment-receipt-print/{payment_id}', 'SupplierReportController@supplier_payment_print')->name('supplier-payment-receipt-print');
    		// supplier payment report end
    		
    
    	    // product reorder report
    	Route::get('product-reorder-report','ReportController@product_reorder_report')->name('product-reorder-report');
    
    
    
    
    
    		// profit calculation
        Route::get('profit_calculation','ProfitReportController@profit_calculation')->name('profit_calculation');
        Route::get('prifit-report-monthwise-print/{from_date}/{to_date}', 'ProfitReportController@month_wise')->name('sales-report-print');
        Route::get('prifit-report-brandwise-print/{from_date}/{to_date}/{brand_id}', 'ProfitReportController@brand_wise');
        Route::get('prifit-report-otherwise-print/{from_date}/{to_date}', 'ProfitReportController@other_wise');
        Route::get('prifit-report-repairwise-print/{from_date}/{to_date}', 'ProfitReportController@repair_wise');
        Route::get('prifit-report-percentage-print/{from_date}/{to_date}', 'ProfitReportController@profit_percentage');
        Route::get('prifit-report-product-subcatwise-print/{from_date}/{to_date}', 'ProfitReportController@profit_sub_cat_wise');
        Route::get('prifit-report-product-billwise-print/{from_date}/{to_date}', 'ProfitReportController@profit_billwise')->name('prifit-report-product-billwise-print');
        Route::post('profit_percentage_jsonall', 'ProfitReportController@profit_percentage_jsonall')->name('profit_percentage_jsonall');
        Route::get('prifit-report-received-billwise-print/{from_date}/{to_date}', 'ProfitReportController@receivedBillprofit_billwise')->name('prifit-report-received-billwise-print');
        Route::get('prifit-report-bill-billwise-print/{from_date}/{to_date}', 'ProfitReportController@billPrint')->name('prifit-report-bill-billwise-print');
        Route::get('profit-report-commission-distribution-print/{from_date}/{to_date}', 'ProfitReportController@profit_commission_bill')->name('profit-report-commission-distribution-print');
        Route::get('profit-report-repair-commission-distribution-print/{from_date}/{to_date}', 'ProfitReportController@profit_crepair_ommission_bill')->name('profit-report-repair-commission-distribution-print');
        Route::get('profit-report-half-commission-distribution-print/{from_date}/{to_date}', 'ProfitReportController@half_payment_new__commission')->name('profit-report-half-commission-distribution-print');
        Route::get('profit-report-repair-half-commission-distribution-print/{from_date}/{to_date}', 'ProfitReportController@half_payment_repair_commission')->name('profit-report-repair-half-commission-distribution-print');
        Route::get('profit-report-old-bill-print/{from_date}/{to_date}', 'ProfitReportController@old_bill_print')->name('profit-report-old-bill-print');
        Route::get('profit-report-software-full-commission-print/{from_date}/{to_date}', 'ProfitReportController@software_setup_commisionfull')->name('profit-report-software-full-commission-print');
        Route::get('profit-report-software-half-commission-print/{from_date}/{to_date}', 'ProfitReportController@software_setup_commision_half')->name('profit-report-software-half-commission-print');
        
        
        
        
    	
    	Route::get('fullbill-commission-report/{sale_type}/{from_date}/{to_date}', 'ProfitReportController@fullBillCommission')->name('fullbill-commission-report');
    	Route::get('fullbill-repair-commission-report/{sale_type}/{from_date}/{to_date}', 'ProfitReportController@fullBillRepairCommission')->name('fullbill-repair-commission-report');
    	Route::get('fullbill-software-commission-report/{sale_type}/{from_date}/{to_date}', 'ProfitReportController@fullBillSoftwareCommission')->name('fullbill-software-commission-report');
    	Route::get('halfbill-commission-report/{sale_type}/{from_date}/{to_date}', 'ProfitReportController@halfBillCommission')->name('halfbill-commission-report');
    	Route::get('halfbill-repair-commission-report/{sale_type}/{from_date}/{to_date}', 'ProfitReportController@halfBillRepairCommission')->name('halfbill-repair-commission-report');
    	Route::get('halfbill-software-commission-report/{sale_type}/{from_date}/{to_date}', 'ProfitReportController@halfBillSoftwareCommission')->name('halfbill-software-commission-report');
        
        
        
    	// leave report route start
    	Route::get('leave-report','LeaveReportController@leave_report')->name('leave-report');
    	Route::post('leave-approve-update','LeaveReportController@leave_approve_update')->name('leave-approve-update');
    	Route::post('leave-search','LeaveReportController@leave_search')->name('leave-search');
    	
    	Route::post('emp-leave-search','LeaveReportController@emp_leave_search')->name('emp-leave-search');
    	Route::post('emp-leave-report-details','LeaveReportController@emp_leave_report_details')->name('emp-leave-report-details');
    	Route::get('emp-leave-details-print/{emp_id}/{from_date}/{to_date}','LeaveReportController@emp_leave_details_print')->name('emp-leave-details-print');
    
    
    
    	// vat tax report route start
    	Route::get('vat-tax-report', 'VatTaxReportController@vat_tax_report')->name('vat-tax-report');
    	Route::post('vat-tax-report-search', 'VatTaxReportController@vat_tax_report_search')->name('vat-tax-report-search');
    	Route::post('vat-tax-report-print', 'VatTaxReportController@vat_tax_report_print')->name('vat-tax-report-print');
    	Route::post('vat-tax-bill-details', 'VatTaxReportController@vat_tax_bill_details')->name('vat-tax-bill-details');
    	Route::post('vat-tax-document-received', 'VatTaxReportController@vat_tax_document_received')->name('vat-tax-document-received');
    	// vat tax report route end
    	
    	
    	// attendance report route start
    	Route::get('attendance-report','AttendanceReport@index')->name('attendance-report');
    	Route::post('attendance-search','AttendanceReport@search')->name('attendance-search');
    	// attendance report route end
    
    
    });
    	// report route  end
    
    
    
    
    
    	///  product return route start
    Route::group(['as'=>'return.', 'namespace'=>'ProductReturn', 'prefix'=>'return/', 'middleware'=>'auth'], function(){
    	Route::get('sales_return', 'SalesReturnController@index')->name('sales_return');
    	Route::post('select_serial_product', 'SalesReturnController@select_serial_product')->name('select_serial_product');
    	Route::post('return_add_cart', 'SalesReturnController@return_add_cart')->name('return_add_cart');
    	Route::post('sales_return_submit', 'SalesReturnController@sales_return_submit')->name('sales_return_submit');
    
        
        Route::get('purchase_return', 'PurchaseReturnController@purchase_return')->name('purchase_return');
    	Route::post('invoice_select', 'PurchaseReturnController@invoice_select')->name('invoice_select');
    	Route::post('invoice_product', 'PurchaseReturnController@invoice_product')->name('invoice_product');
    	Route::post('product_serial', 'PurchaseReturnController@product_serial')->name('product_serial');
    	Route::post('purchase_return_submit', 'PurchaseReturnController@purchase_return_submit')->name('purchase_return_submit');
    	
    	
    
    });
    	/// product return route end
    	
    	
    		// apps tada payment route start
    Route::group(['as'=>'apps.tada-payment.', 'namespace'=>'Apps', 'prefix'=>'apps/tada-payment', 'middleware'=>'auth'], function(){ 
    
    	Route::post('pending-tada', 'TadapaymentController@pending_tada')->name('pending-tada');
    	Route::post('store', 'TadapaymentController@store')->name('store');
    	Route::post('payment-select', 'TadapaymentController@payment_select')->name('payment-select');
    	Route::post('payment-details', 'TadapaymentController@payment_details')->name('payment-details');
    	Route::post('update', 'TadapaymentController@update')->name('update');
    	Route::post('delete', 'TadapaymentController@destroy')->name('delete');
    
    });
    Route::resource('apps/tada-payment', 'Apps\TadapaymentController');
    
    	// apps tada payment route end
    
    
    
    	// apps cash requisition payment route start
    Route::group(['as'=>'apps.cash-requisition-payment.', 'namespace'=>'Apps', 'prefix'=>'apps/cash-requisition-payment', 'middleware'=>'auth'], function(){ 
    
    	Route::get('/', 'CashRequisitionPaymentController@index')->name('index');
    	Route::post('pending-requisition', 'CashRequisitionPaymentController@pending_requisition')->name('pending-requisition');
    	Route::post('store', 'CashRequisitionPaymentController@store')->name('store');
    	Route::post('payment-select', 'CashRequisitionPaymentController@payment_select')->name('payment-select');
    	Route::post('payment-details', 'CashRequisitionPaymentController@payment_details')->name('payment-details');
    	Route::post('update', 'CashRequisitionPaymentController@update')->name('update');
    	Route::post('delete', 'CashRequisitionPaymentController@destroy')->name('delete');
    
    });
    	// apps cash requisition payment route end
    
    
    	// apps car fuel payment route start
    Route::group(['as'=>'apps.car-fuel-payment.', 'namespace'=>'Apps', 'prefix'=>'apps/car-fuel-payment', 'middleware'=>'auth'], function(){ 
    	Route::get('/', 'CarFuelPaymentController@index')->name('index');
    	Route::post('/fuel-balance', 'CarFuelPaymentController@fuel_balance')->name('fuel-balance');
    	Route::post('store', 'CarFuelPaymentController@store')->name('store');
    	Route::post('payment-select', 'CarFuelPaymentController@payment_select')->name('payment-select');
    	Route::post('payment-details', 'CarFuelPaymentController@payment_details')->name('payment-details');
    	Route::post('update', 'CarFuelPaymentController@update')->name('update');
    	Route::post('delete', 'CarFuelPaymentController@destroy')->name('delete');
    });
    	// apps car fuel payment route end
    
    	
    	// car over time payment route start
    Route::group(['as'=>'apps.overtime-payment.', 'namespace'=>'Apps', 'prefix'=>'apps/overtime-payment', 'middleware'=>'auth'], function(){ 
    	Route::get('/', 'DriverOverTimePayment@index')->name('index');
    	Route::get('/overtime-schedule/{driver_id}', 'DriverOverTimePayment@overtimeSchedule')->name('overtime-schedule');
    	Route::post('store', 'DriverOverTimePayment@store')->name('store');
    	Route::get('payment-select/{driver_id}', 'DriverOverTimePayment@paymentSelect')->name('payment-select');
    	Route::get('payment-details/{payment_id}/{type}', 'DriverOverTimePayment@paymentDetails')->name('payment-details');
    	Route::put('update', 'DriverOverTimePayment@update')->name('update');
    	Route::delete('delete', 'DriverOverTimePayment@destroy')->name('delete');
    });
    	// car over time payment route end	
    	
    
    
    	// checked route start here
    
    Route::group(['as'=>'report_check.', 'namespace'=>'Report_check', 'prefix'=>'report_check/', 'middleware'=>'auth'], function(){
    	Route::get('pending_quotation', 'CheckController@pending_quotation')->name('pending_quotation');
    	Route::get('quotation_check/{id}', 'CheckController@quotation_check')->name('quotation_check');
    
    	Route::get('pending_requisition', 'CheckController@pending_requisition')->name('pending_requisition');
    	Route::get('requisition_check/{id}', 'CheckController@requisition_check')->name('requisition_check');
    
    
    	Route::get('pending_bill', 'CheckController@pending_bill')->name('pending_bill');
    	Route::get('bill_check/{id}', 'CheckController@bill_check')->name('bill_check');
    	Route::get('challan-check/{id}', 'CheckController@challanCheck')->name('challan_check');
    
    	Route::get('pending_purchase', 'CheckController@pending_purchase')->name('pending_purchase');
    	Route::get('purchase_check/{id}', 'CheckController@purchase_check')->name('purchase_check');
    
    	Route::get('pending_stock', 'CheckController@pending_stock')->name('pending_stock');
    	Route::get('stock_check/{id}', 'CheckController@stock_check')->name('stock_check');
    	
    	Route::get('pending_repair_stock', 'CheckController@pending_repair_stock')->name('pending_repair_stock');
    	Route::get('repair_stockin_check/{id}', 'CheckController@repair_stockin_check')->name('repair_stockin_check');
    
    
    	Route::get('pending_damage_stock', 'CheckController@pending_damage_stock')->name('pending_damage_stock');
    	Route::get('damage_stockin_check/{id}', 'CheckController@damage_stockin_check')->name('damage_stockin_check');
    	
    	
    	Route::get('money_receipt_check', 'CheckController@money_receipt_check')->name('money_receipt_check');
    	Route::get('money_receipt_checked/{id}', 'CheckController@receipt_check')->name('money_receipt_checked');
    	
    	
    	Route::get('supplier-payment-check', 'CheckController@supplier_payment_check')->name('supplier-payment-check');
    	Route::get('supplier-payment-checked/{id}', 'CheckController@payment_checked')->name('supplier-payment-checked');
    	
    	
    	Route::get('workshop-challan-check', 'CheckController@workshop_challan_check')->name('workshop-challan-check');
    	Route::get('workshop-challan-checked/{id}', 'CheckController@workshop_challan_checked')->name('workshop-challan-checked');
    	
    	Route::get('workshop-bill-check', 'CheckController@workshop_bill_check')->name('workshop-bill-check');
    	Route::get('workshop-bill-checked/{id}', 'CheckController@workshop_bill_checked')->name('workshop-bill-checked');
    
    	Route::get('workshop-payment-check', 'CheckController@workshop_payment_check')->name('workshop-payment-check');
    	Route::get('workshop-payment-checked/{id}', 'CheckController@workshop_payment_checked')->name('workshop-payment-checked');
    
    
    });
    	// checked route end here
    
    	// approved route start here
    
    Route::group(['as'=>'report_approve.', 'namespace'=>'Report_check', 'prefix'=>'report_approve/', 'middleware'=>'auth'], function(){
    	Route::get('pending_quotation_approve', 'ApproveController@pending_quotation_approve')->name('pending_quotation_approve');
    	Route::get('quotation_approve/{id}', 'ApproveController@quotation_approve')->name('quotation_approve');
    
    	Route::get('pending_requisition_approve', 'ApproveController@pending_requisition_approve')->name('pending_requisition_approve');
    	Route::get('requisition_approve/{id}', 'ApproveController@requisition_approve')->name('requisition_approve');
    
    
    	Route::get('pending_bill_approve', 'ApproveController@pending_bill_approve')->name('pending_bill_approve');
    	Route::get('bill_approve/{id}', 'ApproveController@bill_approve')->name('bill_approve');
    	Route::get('challan-approve/{id}', 'ApproveController@challanApprove')->name('challan_approve');
    	
    	
    	Route::get('pending-workshop-bill-approve', 'ApproveController@pending_workshop_bill_approve')->name('pending-workshop-bill-approve');
    	Route::get('workshop-bill-approve/{id}', 'ApproveController@workshop_bill_approve')->name('workshop-bill-approve');
    
    
    	Route::get('pending-workshop-payment-approve', 'ApproveController@pending_workshop_payment')->name('pending-workshop-payment-approve');
    	Route::get('workshop-payment-approve/{id}', 'ApproveController@workshop_payment_approve')->name('workshop-payment-approve');
    
    
    
    		// money receipt approve route
    	Route::get('pending-money-receipt', 'ApproveController@pending_money_receipt')->name('pending-money-receipt');
    	Route::post('money-receipt-approve/{id}', 'ApproveController@money_receipt_approve')->name('money-receipt-approve');
    	Route::post('account-select', 'ApproveController@account_select')->name('account-select');
    
    	
    		// supplier payment route
    	Route::get('supplier-payment-approve', 'ApproveController@supplier_payment_approve')->name('supplier-payment-approve');
    	Route::get('supplier-payment-approved/{id}', 'ApproveController@payment_approved')->name('supplier-payment-approved');
    	
    	
    	
    		// tada payment approve route
    	Route::get('pending-tada-payment-approve', 'ApproveController@pending_tada_payment')->name('pending-tada-payment-approve');
    	Route::get('tada-payment-approve/{id}', 'ApproveController@tada_payment_approve')->name('tada-payment-approve');
    	
    	
    			// cash requisition payment approve route
    	Route::get('pending-cash-requisition-payment-approve', 'ApproveController@pending_cash_requisition_payment')->name('pending-cash-requisition-payment-approve');
    	Route::get('cash-requisition-payment-approve/{id}', 'ApproveController@cash_requisition_payment_approve')->name('cash-requisition-payment-approve');
    	
    	
    			// overtime payment approve route
    	Route::get('pending-overtime-payment', 'ApproveController@pendingOvertimePayment')->name('pending-overtime-payment');
    	Route::get('overtime-payment-approve/{id}', 'ApproveController@overtimePaymentApprove')->name('overtime-payment-approve');
    
        
        // overtime payment approve route
		Route::get('pending-investment-profit-payment', 'ApproveController@pendingInvestmentProfitPayment')->name('pending-investment-profit-payment');
		Route::get('investment-profit-payment-approve/{id}', 'ApproveController@investmentPaymentApprove')->name('investment-profit-payment-approve');

    
    });
    	// approved route end here
    
    
    
    
    
    
        // apps report route start
    Route::group(['as'=>'apps-report.', 'namespace'=>'AppsReport', 'prefix'=>'apps-report/', 'middleware'=>'auth'], function(){
    
    		// schedule report route start 
    	Route::get('service-report', 'ScheduleReportController@service_report')->name('service-report');
    	Route::get('service-message-report', 'ScheduleReportController@service_message_report')->name('service-message-report');
    	Route::get('refresh-schedule', 'ScheduleReportController@refresh_schedule')->name('refresh-schedule');
    	Route::post('search-schedule', 'ScheduleReportController@search_schedule')->name('search-schedule');
    	Route::post('search-schedule-tada', 'ScheduleReportController@search_schedule_tada')->name('search-schedule-tada');
    	Route::post('chat-details', 'ScheduleReportController@chat_details')->name('chat-details');
    	Route::post('mail-message', 'ScheduleReportController@mail_message')->name('mail-message');
    	Route::post('mail-message-details', 'ScheduleReportController@mail_message_details')->name('mail-message-details');
    	Route::get('schedule-mail-report', 'ScheduleReportController@schedule_mail_report')->name('schedule-mail-report');
    	Route::post('mail-sent', 'ScheduleReportController@mail_sent')->name('mail-sent');
    	Route::post('search-mail-message', 'ScheduleReportController@search_mail_message')->name('search-mail-message');
    		// schedule report route end
    
        
    
    	// tada report route start
    	Route::get('tada-report', 'TadaReportController@tada_report')->name('tada-report');
    	Route::post('tada-approve', 'TadaReportController@tada_approve')->name('tada-approve');
    	Route::post('check-pending-tada/{from_date?}/{to_date?}', 'TadaReportController@CheckPendingTada')->name('check-pending-tada');
    	Route::post('pending-tada-details/{from_date?}/{to_date?}', 'TadaReportController@pending_tada_details')->name('pending-tada-details');
    	Route::post('paid-tada-details/{from_date?}/{to_date?}', 'TadaReportController@paid_tada_details')->name('paid-tada-details');
    	Route::post('tada-details', 'TadaReportController@tada_details')->name('tada-details');
    	Route::post('search-tada', 'TadaReportController@search_tada')->name('search-tada');
    	Route::post('payment-pending-tada/{from_date?}/{to_date?}', 'TadaReportController@payment_pending_tada')->name('payment-pending-tada');
    	Route::post('hold-payment-tada/{from_date?}/{to_date?}', 'TadaReportController@hold_payment_tada')->name('hold-payment-tada');
    	Route::get('tada-report-print', 'TadaReportController@tada_report_print')->name('tada-report-print');
    	Route::post('tada-non-approve', 'TadaReportController@tada_non_approve')->name('tada-non-approve');
    	Route::post('tada-unhold', 'TadaReportController@tadaUnhold')->name('tada-unhold');
    	Route::post('tada-hold', 'TadaReportController@tadaHold')->name('tada-hold');
    	Route::post('tada-report/filter', 'TadaReportController@tadaFilter')->name('tada-report.filter');
    	// tada report route end
    		
    		
    	
    			//tada payment  report route start
    	Route::get('tada-payment-report', 'TadaPaymentReportController@tada_payment_report')->name('tada-payment-report');
    	Route::post('tada-payment-details', 'TadaPaymentReportController@tada_payment_details')->name('tada-payment-details');
    	Route::post('tada-payment-search', 'TadaPaymentReportController@tada_payment_search')->name('tada-payment-search');
    	Route::post('tada-payment-lock', 'TadaPaymentReportController@tada_payment_lock')->name('tada-payment-lock');
    	Route::post('tada-payment-unlock', 'TadaPaymentReportController@tada_payment_unlock')->name('tada-payment-unlock');
    	Route::post('tada-payment-report-print', 'TadaPaymentReportController@tada_payment_report_print')->name('tada-payment-report-print');
    		// tada payment report  route end
    
    		
    
    
                // cash requisition report route start
        Route::get('cash-requisition-report', 'CashrequisitonReportController@cash_requisition_report')->name('cash-requisition-report');
        Route::post('paid-cash-requisition-details', 'CashrequisitonReportController@paid_cash_requisition_details')->name('paid-cash-requisition-details');
        Route::post('approve-pending-cash-requisition-details', 'CashrequisitonReportController@pending_cash_requisition_details')->name('approve-pending-cash-requisition-details');
        Route::post('over-payment-pending-cash-requisition-details', 'CashrequisitonReportController@overPaymentApprovePendig')->name('over-payment-pending-cash-requisition-details');
        Route::post('payment-pending-cash-requisition-details', 'CashrequisitonReportController@payment_pending_cash_requisition')->name('payment-pending-cash-requisition-details');
        Route::post('hold-payment-cash-requisition-details', 'CashrequisitonReportController@hold_payment_cash_requisiton')->name('hold-payment-cash-requisition-details');
        
        Route::post('cash-requisition-approve', 'CashrequisitonReportController@cash_requisiton_approve')->name('cash-requisition-approve');
        Route::post('cash-requisition-non-approve', 'CashrequisitonReportController@cash_requisiton_non_approve')->name('cash-requisition-non-approve');
        Route::post('cash-requisition-details', 'CashrequisitonReportController@cash_requisiton_details')->name('cash-requisition-details');
        Route::post('search-cash-requisition', 'CashrequisitonReportController@search_cash_requisition')->name('search-cash-requisition');
        Route::get('cash-requisition-pending-payment-print', 'CashrequisitonReportController@payment_pending_print')->name('cash-requisition-pending-payment-print');
            // cash requisition report route end
    		
    		
    		//cash requisition payment report route start
    	Route::get('cash-requisition-payment-report', 'CashRequiPaymentReportController@cash_requisition_payment_report')->name('cash-requisition-payment-report');
    	Route::post('cash-requisition-payment-details', 'CashRequiPaymentReportController@cash_requisition_payment_details')->name('cash-requisition-payment-details');
    	Route::post('cash-requisition-payment-search', 'CashRequiPaymentReportController@cash_requisition_payment_search')->name('cash-requisition-payment-search');
    	Route::post('cash-requisition-payment-lock', 'CashRequiPaymentReportController@cash_requisition_payment_lock')->name('cash-requisition-payment-lock');
    	Route::post('cash-requisition-payment-unlock', 'CashRequiPaymentReportController@cash_requisition_payment_unlock')->name('cash-requisition-payment-unlock');
    		//cash requisition payment report route end
    
    
    	// tada cash requisition purpose report route start
    	Route::get('tada-cash-req-purpose-report','TadaCashPurposeReportController@tada_cash_report')->name('tada-cash-req-purpose-report');
    	Route::post('tada-cash-purpose','TadaCashPurposeReportController@tada_cash_purpose')->name('tada-cash-purpose');
    	Route::post('tada-purpose-search','TadaCashPurposeReportController@tada_purpose_search')->name('tada-purpose-search');
    	Route::post('tada-purpose-pagination-search','TadaCashPurposeReportController@tada_purpose_pagination_search')->name('tada-purpose-pagination-search');
    	Route::post('cash-requisition-purpose-search','TadaCashPurposeReportController@cash_requisition_purpose_search')->name('cash-requisition-purpose-search');
    	Route::post('cash-requisition-purpose-pagination-search','TadaCashPurposeReportController@cash_requisition_purpose_pagination_search')->name('cash-requisition-purpose-pagination-search');
    	// tada cash requisition purpose report route end
    	
    	
    	
            // individual tada and cash requisition report route start
        Route::get('individual-tada-cash-req-report', 'IndividualTadaCashReqReportController@individual_tada_cash_report')->name('individual-tada-cash-req-report');
        Route::post('individual-tada-search', 'IndividualTadaCashReqReportController@individual_tada_search')->name('individual-tada-search');
        Route::post('individual-tada-pagination-search', 'IndividualTadaCashReqReportController@individual_tada_pagination_search')->name('individual-tada-pagination-search');
        Route::post('individual-cash-requisition-search', 'IndividualTadaCashReqReportController@individual_cash_requisition_search')->name('individual-cash-requisition-search');
        Route::post('individual-cash-requisition-pagination-search', 'IndividualTadaCashReqReportController@individual_cash_requisition_pagination_search')->name('individual-cash-requisition-pagination-search');
            // individual tada and cash requisition report route end
            
            
        	// car fuel payment report route start
    	Route::get('car-fuel-payment-report','CarFuelPaymentController@paymentReport')->name('car-fuel-payment-report');
    	Route::post('car-fuel-payment-details','CarFuelPaymentController@paymentDetails')->name('car-fuel-payment-details');
    	Route::post('car-fuel-payment-lock','CarFuelPaymentController@paymentLock')->name('car-fuel-payment-lock');
    	Route::post('car-fuel-payment-unlock','CarFuelPaymentController@paymentUnlock')->name('car-fuel-payment-unlock');
    	Route::post('car-fuel-payment-search','CarFuelPaymentController@paymentSearch')->name('car-fuel-payment-search');
    	// car fuel payment report route end
    
    
    	   	// car schedule report route start
    	Route::get('car-schedule-report','CarScheduleController@scheduleReport')->name('car-schedule-report');
    	Route::post('car-schedule-report-search','CarScheduleController@scheduleReportSearch')->name('car-schedule-report-search');
    	Route::get('car-schedule-stoppage/{schedule_id}','CarScheduleController@scheduleStoppage')->name('car-schedule-stoppage');
    	// car schedule report route end
    
        	// overtime payment report route start
    	Route::get('overtime-payment-report','OvertimePaymentController@overtimePaymentReport')->name('overtime-payment-report');
    	Route::get('payment-detail/{payment_id}','OvertimePaymentController@paymentDetail')->name('payment-detail');
    	Route::get('overtime-payment-unlock/{payment_id}','OvertimePaymentController@paymentUnlock')->name('overtime-payment-unlock');
    	Route::get('overtime-payment-lock/{payment_id}','OvertimePaymentController@paymentLock')->name('overtime-payment-lock');
    	Route::post('overtime-payment-search','OvertimePaymentController@paymentSearch')->name('overtime-payment-search');
    	// overtime payment report route end
    	
    	
    		// request quotation report route start
    	Route::get('request-quotation-report', 'RequestQuotationController@quotationReport')->name('request-quotation-report');
    	Route::get('quotation-request-details/{id}', 'RequestQuotationController@quotationDetails')->name('quotation-request-details');
    	Route::post('quotation-request-search', 'RequestQuotationController@quotationSearch')->name('quotation-request-search');
    	// request quotation report route end
    
    });
        // apps report route end
        
});
