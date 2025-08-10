<?php
    include("../connection.php");
    // include_once ("fpdf/fpdf.php");
    include ("fpdf/pdf_mc_table.php");
    // $pdf = new FPDF();
    $cmd = "select * from users where userId = '$_SESSION[userId]'";
    $result = mysqli_query($con,$cmd);
    $row_user = mysqli_fetch_array($result);

    $cmd = "select * from orders where odrId = '$_REQUEST[order_id]'";
    $result_ordermanage = mysqli_query($con,$cmd);
    $row_ordermanage = mysqli_fetch_array($result_ordermanage);
    


    $pdf = new PDF_MC_TABLE();
     
    $pdf -> SetMargins(0,0,0); 
    $pdf -> AddPage();
    $pdf -> SetAutoPageBreak(10);
    //header
    $pdf -> SetFont("Arial","",25);
    $pdf -> SetFillColor(234, 250, 241);
    $pdf -> Cell(0,15,"Fress Bazzar",1,1,'C',true);//fifth argument 0 for add next cell in same line
    // $pdf -> Image("f1.png",10,20,20,20,"PNG");
    
    //text after header
    $pdf -> Ln(10);
    $pdf -> SetFont("Arial","",15);
    $pdf -> MultiCell(150,9,"Bill To : $row_user[name] ",0,"L",false);
    
    $pdf -> SetXY(150,15);
    $pdf -> MultiCell(0,10,"Order ID : $_REQUEST[order_id]",0,"L",false);
    
    $pdf -> SetXY(150,$pdf->GetY());
    $pdf -> MultiCell(0,9,"Date : ".date("d\/m\/Y",strtotime($row_ordermanage["odrDate"])),0,"L",false);
    
    $pdf -> SetXY(0,$pdf->GetY()+5);
    $pdf -> MultiCell(0,9,"Address : $row_ordermanage[odrAddress]" ,0,"L",false);

    $pdf -> SetXY(150,$pdf->GetY());//add after above MultiCell It Get Runtime Y Position so address is long then above contet is move nextrow
    //after code
    $pdf -> SetXY(0,$pdf->GetY()+10);
    // $pdf -> Cell(0,11,"BOOKING DETAIL",1,1,'C');
        
    $widtharr = array(115,30,30,35);
    $pdf -> SetFont("Arial","B",17);
    $pdf -> SetLineHeight(9);
    $pdf -> SetWidths($widtharr);
    $pdf -> SetAligns(array('C','C','C','C'));
    $pdf -> Row(array("Products","Price","Qty(KG)","Total"));
    $pdf -> SetFont("Arial","",17);

    //wrte following code for print product and generate bill
    $pdf -> SetFont("Arial","",15);
    $pdf -> SetLineHeight(9);
    $cmd_oitem = "select p.*,oi.* from orderitems oi,products p where p.proId = oi.proId and oi.odrId = '$_REQUEST[order_id]'";
    $result_oitem = mysqli_query($con,$cmd_oitem);
    $total = 0;
    $gtotal = 0;
    $discount = 10;
    while($row_item = mysqli_fetch_array($result_oitem))
    {
        $total = $row_item["price"] * $row_item["qty"];
        $pdf -> Row(array("$row_item[proName]","$row_item[price]","$row_item[qty]","$total"));
        $gtotal += $total;
    }
    $total_discount = ($gtotal * $discount)/100;
    $pdf -> SetFont("arial","B",17);
    $pdf -> Row(array("Total","","","$gtotal"));
    $pdf -> Row(array("Discount($discount%)","","","$total_discount"));
    $pdf -> Row(array("Grant Total","","","$row_ordermanage[grandTotal]"));
    
    $pdf -> SetLineWidth(10);
    $pdf -> Output("I",$row_user["name"]."(".date("d\/m\/Y",strtotime($row_ordermanage["odrDate"])).").pdf");
?>