<style>
  /* CSS styles for printing */
  @media print {
    /* Hide the print button */
    #print_button {
      display: none;
    }

    .printarea{
      @if($purchase->property_id == 1)
      background-color: ;
      @elseif($purchase->property_id == 2)
      background-color: ;
      @elseif($purchase->property_id == 3)
      background-color: ;
      @endif
    }
    th, td{
      @if($purchase->property_id == 1)
      background-color: ;
      @elseif($purchase->property_id == 2)
      background-color: ;
      @elseif($purchase->property_id == 3)
      background-color: ;
      @endif
    }
  }

  .printarea {
    height: 6.70in; /* 5.14 */
    width: 5.10in; /* 4.18 */
    margin: 0.5in auto;
    border: 1px solid black;
    display: flex;
    flex-direction: column;
    position: relative; /* Set position to relative */
    @if($purchase->property_id == 1)
    background-color: #87CEEB;
    @elseif($purchase->property_id == 2)
    background-color: #FFD700;
    @elseif($purchase->property_id == 3)
    background-color: #C8E6C9;
    @endif
  }

  .footer {
    position: absolute; /* Set position to absolute */
    bottom: 0; /* Align to the bottom */
    width: 100%; /* Set width to 100% */
    margin-bottom: 1px;
  }

  tr {
    display: flex;
    justify-content: left;
    font-size: 17px;
    padding: 4px;
  }

  @font-face {
    font-family: "Code 128";
    src: url("../code128.ttf");
  }

  .barcode {
    font-family: "Code 128", sans-serif;
    color: #000000;
    font-size: 50px;
    display: flex;
    margin-top: 0px;
    justify-content: center;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    justify-content: left;
    margin-top: 6px;
    background-color: #1569C7;
    /* background-color: #e6ffe6;  */
    /* background-color: #FFD700;  */
  }

  tr {
    display: table-row;
  }

  th,
  td {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    padding: 4px;
    text-align: left;
  }

  #th1 {
    width: auto;
    font-weight: bold;
    @if($purchase->property_id == 1)
    background-color: #87CEEB;
    @elseif($purchase->property_id == 2)
    background-color: #FFD700;
    @elseif($purchase->property_id == 3)
    background-color: #C8E6C9;
    @endif
  }

  #th2 {
    width: auto;
    font-weight: normal;
    border-bottom: 1px solid black;
    @if($purchase->property_id == 1)
    background-color: #87CEEB;
    @elseif($purchase->property_id == 2)
    background-color: #FFD700;
    @elseif($purchase->property_id == 3)
    background-color: #C8E6C9;
    @endif
  }
</style>
<div class="printarea">
  <div style="display: flex; justify-content: center; font-family: Impact; font-size: 18px;">REPUBLIC OF THE PHILIPPINES</div>
  <div style="display: flex; justify-content: center; font-family: Impact; font-size: 18px;">PROVINCE OF NEGROS ORIENTAL</div>
  <div style="display: flex; justify-content: center; font-family: Impact; font-size: 18px;">MUNICIPALITY OF MABINAY</div>
  @if($purchase->item_cost < 50000)
  <div style="display: flex; justify-content: center; font-family: Impact; font-size: 15px;" >Semi-Expandable Property</div>
  @endif
  <div style="margin: 1px;">
    <table width="100%">
      <tr>
        <th id="th1">PROPERTY NO. </th><th  id="th2">{{ $purchase->property_no_generated  }}</th>
      </tr>
      <tr>
        <th id="th1">ASSET DESCRIPTION: </th><th id="th2">{{ $purchase->item_description   }}</th>
      </tr>
      <tr>
        <th id="th1">SERIAL NO.  </th><th id="th2">{{ $purchase->serial_number  }}</th>
      </tr>
      <tr>
        <th id="th1">UNIT PRICE: </th><th id="th2">{{ number_format($purchase->item_cost, 2)  }}</th>
      </tr>
      <tr>
        <th id="th1">DATE ACQUIRED: </th><th id="th2">{{ $purchase->date_acquired  }}</th>
      </tr>
      <tr>
        <th id="th1">DEPARTMENT/OFFICE: </th><th id="th2">{{ $purchase->office_name  }}</th>
      </tr>
      <tr>
        <th id="th1">ACCOUNTABLE OFFICER: </th><th id="th2">{{ $purchase->office_officer  }}</th>
      </tr>
    </table> 
    <br>
    <div class="footer">
      <div style="display: flex; justify-content: center; font-family: Impact; font-size: 20px;">LUCRECIA C. NICOLAS</div>
      <img id="signature" src="{{ url('/Uploads/Images/signature1.png') }}" width="" height="" style="position: absolute; bottom: 65%; left: 51%; transform: translateX(-50%); z-index: 2;">
      <div style="font-size: 18px; margin-top: 2px; text-align: center; width:100%;">General Services Officer/Property Officer</div>
      <div style="font-size: 18px; margin-top: 6px; text-align: center; width:100%;">Tampering of this sticker is punishable by law</div>
      <div style="display: flex; justify-content: center; font-family: Arial; font-size: 34px; font-weight: 700;">DO NOT REMOVE</div>
      <div class="barcode">{{ $purchase->property_no_generated }}</div>
    </div>
</div>
</div>