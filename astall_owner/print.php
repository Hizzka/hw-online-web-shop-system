<?php if (isset($_SESSION['id']))?>
<?php include('stall_owner_session.php'); ?>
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
  $cart_table = mysqli_query($conn, "select  * from rental_details where stall_owner_ID='{$_GET["id"]}'") or die(mysqli_error());
  $cart_count = mysqli_num_rows($cart_table);
  while ($cart_row = mysqli_fetch_array($cart_table)) {
      $rental_id = $cart_row['rental_id'];
      $stall_owner_ID=$cart_row['stall_owner_ID'];


      $stall_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$stall_owner_ID'") or die(mysqli_error());
      $stall_row = mysqli_fetch_array($stall_query);


	  
	  $obj=new IndianCurrency($cart_row["amount"]);
	 

	  $info=[
      "name"=>ucwords($stall_row['Firstname'] . " " . $stall_row['Lastname']),
      "address"=>ucwords ($stall_row["Address"]),
      "cn"=>$stall_row["Contact_Number"],
      "email"=>$stall_row["Email"],
     
      "date"=>$currentdate = date("m-d-Y"),


		"total_amt"=>$cart_row["amount"],
		"words"=> $obj->get_words(),
	  ];
  }
  
  //invoice Products
  $products_info=[];
  
  //Select Invoice Product Details From Database
  $sql="select * from rental_details where stall_owner_ID='{$_GET["id"]}'";
  $res=$conn->query($sql);
  if($res->num_rows>0){
	  while($row=$res->fetch_assoc()){
		   $products_info[]=[
			"transactioncode"=>$row["transactioncode"],
                      "expiry_date"=>date("m-d-Y",strtotime($row["expiry_date"])),
			"amount"=>$row["amount"],
			"date"=>date("m-d-Y",strtotime($row["date"])),
		
		   ];
	  }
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
      
      //Display Invoice no
      // $this->SetY(55);
      // $this->SetX(-60);
      // $this->Cell(50,7,"Invoice No : ".$info["invoice_no"]);
      
      //Display Invoice date
      $this->SetY(45);
      $this->SetX(-50);
      $this->Cell(50,7,"Date : ".$info["date"]);
      
      //Display Table headings
      $this->SetY(70);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      $this->Cell(50,9,"TRANSACTION CODE",1,0);
      $this->Cell(50,9,"DATE",1,0,"C");
      $this->Cell(50,9,"EXPIRY DATE",1,0,"C");
      $this->Cell(40,9," AMOUNT",1,1,"C");
      $this->SetFont('Arial','',12);
      
      //Display table product rows
      foreach($products_info as $row){
        $this->Cell(50,9,$row["transactioncode"],"LR",0,"C");
        $this->Cell(50,9,$row["date"],"R",0,"C");
        $this->Cell(50,9,$row["expiry_date"],"R",0,"C");
        $this->Cell(40,9,$row["amount"],"R",1,"C");
      }
      //Display table empty rows
      for($i=0;$i<12-count($products_info);$i++)
      {
        $this->Cell(50,9,"","LR",0);
        $this->Cell(50,9,"","R",0,"R");
        $this->Cell(50,9,"","R",0,"C");
        $this->Cell(40,9,"","R",1,"R");
      }
      //Display table total row
      $this->SetFont('Arial','B',12);
      $this->Cell(150,9,"TOTAL",1,0,"R");
      $this->Cell(40,9,$info["total_amt"],1,1,"R");
      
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