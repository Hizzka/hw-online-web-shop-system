<?php include('customer_session.php'); ?>
<?php 
  require ("fpdf/fpdf.php");
  require ("word.php");
  require "connect.php"; 

  //customer and invoice details
  $info=[
    "fname"=>"",
    "lname"=>"",
    "name"=>"",
    "address"=>",",
    "cn"=>"",
    "email"=>"",
    
  
    "total_amt"=>"",
    "words"=>"",
  ];
  
  //Select Invoice Details From Database
  $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and status='Processing'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {
                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];

                                     
                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);

                                        $user_query = mysqli_query($conn, "select * from customer where c_id='$cus_id'") or die(mysqli_error());
                                        $row3 = mysqli_fetch_array($user_query);

                                        $user_query = mysqli_query($conn, "SELECT SUM(total) AS total_amt FROM `order_details` where memberID='$cus_id' and status='Processing'") or die(mysqli_error());
                                        $row4 = mysqli_fetch_array($user_query);


	  
	  $obj=new IndianCurrency($row4["total_amt"]);

	 

	  $info=[
		"name"=>ucwords($row3['fname'] . " " . $row3['lname']),
		"address"=>ucwords ($row3["address"]),
		"cn"=>$row3["cn"],
		"email"=>$row3["c_email"],
   
    "date"=>$currentdate = date("m-d-Y"),
		"total_amt"=>$row4["total_amt"],
		"words"=> $obj->get_words(),
	  ];
  }
  
  //invoice Products
  $products_info=[];
  
  //Select Invoice Product Details From Database
  $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and status='Processing'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {
                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];
                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);

                                        $user_query = mysqli_query($conn, "select * from customer where c_id='$cus_id'") or die(mysqli_error());
                                        $row3 = mysqli_fetch_array($user_query);

                                      

		   $products_info[]=[
		
        "pn"=>$product_row["product_name"],
			"price"=>$cart_row["price"],
			"qty"=>$cart_row["qty"],
			"total"=>$cart_row["total"],
      "modeofpayment"=>$cart_row["modeofpayment"],
		   ];
	  
  }
  
  class PDF extends FPDF
  {
    function Header(){
      
      //Display Company Info
      $this->SetFont('Arial','B',14);
      $this->Cell(50,10,"Highway 1647",0,1);
      $this->SetFont('Arial','',14);
      $this->Cell(50,7,"Osias, Kabacan,",0,1);
    
      
      //Display INVOICE text
      $this->SetY(15);
      $this->SetX(-40);
      $this->SetFont('Arial','B',18);
      $this->Cell(50,10,"INVOICE",0,1);
      
      //Display Horizontal line
      $this->Line(0,30,210,30);
    }
    
    function body($info,$products_info){
      
      //Billing Details
      $this->SetY(35);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      $this->Cell(50,10,"Bill From: ",0,1);
      $this->SetFont('Arial','',12);
      $this->Cell(50,7,"Name : ".$info["name"],0,1);
      $this->Cell(50,7,"Address : ".$info["address"],0,1);
      // $this->Cell(50,7,"Contact Number : ".$info["cn"],0,1);

  
      // $this->Cell(50,7,$info["email"],0,1);
      
      //Display Invoice no
      $this->SetY(45);
      $this->SetX(-70);
      $this->Cell(50,7,"Date : ".$info["date"]);
      
      //Display Invoice date
      $this->SetY(52);
      $this->SetX(-70);
      // $this->SetTextColor(int r [ int g, int b]);
      $this->Cell(50,7,"Email : ".$info["email"]);
      
      //Display Table headings
      $this->SetY(70);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      // $this->Cell(80,9,"DESCRIPTION",1,0);
      $this->Cell(50,9,"Product",1,0,"C");
      $this->Cell(25,9,"Price",1,0,"C");
      $this->Cell(25,9,"Quantity",1,0,"C");
      $this->Cell(50,9,"Mode of Payment",1,0,"C");
      $this->Cell(40,9,"Total",1,1,"C");
      $this->SetFont('Arial','',12);
      
      //Display table product rows
      foreach($products_info as $row){
         $this->SetFont('Arial','',10);
        // $this->Cell(80,9,$row["name"],"LR",0);
        $this->Cell(50,9,$row["pn"],"LR",0,"C");
        $this->Cell(25,9,$row["price"],"R",0,"C");
        $this->Cell(25,9,$row["qty"],"R",0,"C");
        $this->Cell(50,9,$row["modeofpayment"],"R",0,"C");
        $this->Cell(40,9,$row["total"],"R",1,"C");
      }
      //Display table empty rows
      for($i=0;$i<12-count($products_info);$i++)
      {
        $this->Cell(50,9,"","LR",0);
        $this->Cell(25,9,"","R",0,"C");
        $this->Cell(25,9,"","R",0,"C");
        $this->Cell(50,9,"","R",0,"R");
        $this->Cell(40,9,"","R",1,"R");
     
        
      }
      //Display table total row
      $this->SetFont('Arial','B',12);
      $this->Cell(150,9,"TOTAL",1,0,"R");
      $this->Cell(40,9,$info["total_amt"],1,1,"C");
      
      //Display amount in words
      $this->SetY(225);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      $this->Cell(0,9,"Amount in Words ",0,1);
      $this->SetFont('Arial','',12);
      $this->Cell(0,9,$info["words"],0,1);
      
    }
    function Footer(){
      
      //set footer position
      $this->SetY(-50);
      $this->SetFont('Arial','B',12);
      $this->Cell(0,10,"for Highway 1647",0,1,"R");
      $this->Ln(15);
      $this->SetFont('Arial','',12);
      $this->Cell(0,10,"Authorized Signature",0,1,"R");
      $this->SetFont('Arial','',10);
      
      //Display Footer Text
      $this->Cell(0,10,"This is a computer generated invoice",0,1,"C");
      
    }
    
  }
  //Create A4 Page with Portrait 
  $pdf=new PDF("P","mm","A4");
  $pdf->AddPage();
  $pdf->body($info,$products_info);
  $pdf->Output();
?>