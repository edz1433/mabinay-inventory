<!DOCTYPE html>
<html>
<head>
    <style>
        @media print {
            @page {
                size: 8.5in 13in landscape;
            }

            th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid black;
            }
            
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid black;
        }

        th {
            background-color: #f2f2f2;
        }

        tfoot td {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="3" style="border-right: none; border-bottom: none; text-align: center;">
                    <p>Province of Negros Oriental<br>
                    MUNICIPALITY OF MABINAY<br>
                    OFFICE OF THE GENERAL SERVICES</p>
                </th>
                <th colspan="6" style="border-right: none; border-bottom: none; border-left: none; text-align: center;"></th>
                <th colspan="2" style="border-left: none; border-bottom: none; text-align: center; font-style: italic;">
                    <img src="{{ url('/Uploads/Images/logo.png') }}" width="100" height="100"><br>
                    A<span style="color: green;">Green</span>and<span style="color: blue;">Organize</span>Municipality
                </th>
            </tr>
            <tr>
                <th colspan="11" style="border-bottom: none; text-align: center;">
                    <p>
                    REPORT ON THE PHYSICAL COUNT OF PROPERTY, PLANT AND EQUIPMENT<br>
                    <span style="color: red;">COMMUNICATION EQUIPMENT</span><br>
                    (Type of Property, Plant and Equipment)<br>
                    
                    @if(session()->has('date1') && session()->has('date2'))
                        @php
                            $date1 = session('date1');
                            $date2 = session('date2');
                            $formattedDate1 = date("F d", strtotime($date1));
                            $formattedDate2 = date("F d, Y", strtotime($date2));
                            $formattedDate = "";
                    
                            if ($date1 == $date2) {
                                $formattedDate = $formattedDate2;
                            } elseif (date("m", strtotime($date1)) === date("m", strtotime($date2))) {
                                $formattedDate = date("F", strtotime($date1)) . " " . date("d", strtotime($date1)) . "-" . date("d", strtotime($date2)) . ", " . date("Y", strtotime($date1));
                            } else {
                                $formattedDate = $formattedDate1 . " - " . $formattedDate2;
                            }
                        @endphp
                        
                        As of  {{ $formattedDate }}
                    @endif
                    
                
                    </p>
                    <p style="text-align: right; font-style: italic;">Appendix 73</p>
                </th>
            </tr>
            <tr>
                <th rowspan="2" style="text-align: center;">Article</th>
                <th rowspan="2" style="text-align: center;">Description</th>
                <th rowspan="2" style="text-align: center;">Property Number</th>
                <th rowspan="2" style="text-align: center;">Unit of<br> Measure</th>
                <th rowspan="2" style="text-align: center;">Unit Value</th>
                <th rowspan="2" style="text-align: center;">Total Cost</th>
                <th rowspan="2" style="text-align: center;">Quantity<br>Per Property<br>Card</th>
                <th rowspan="2" style="text-align: center;">Quantity<br>Per Physical<br>Count</th>
                <th colspan="2" style="text-align: center;">Shortage/Overage</th>
                <th rowspan="2" style="text-align: center;">Remarks</th>
            </tr>
            <tr>
                <th style="text-align: center;">Quantity</th>
                <th style="text-align: center;">Value</th>
            </tr>
            <tr></tr>
        </thead>
        <tbody>
            @php $total_cost = 0; @endphp
            @foreach($purchases as $pur)
                @if($pur->print_stat == 1)
                <tr>
                    <td></td>
                    <td>{{ $pur->item_descrip }}</td>
                    <td>{{ $pur->property_no_generated }}</td>
                    <td style="text-align: center;">{{ $pur->unit }}</td>
                    <td>&#8369;{{ number_format($pur->item_cost, 2) }}</td>
                    <td>&#8369;{{ number_format($pur->total_cost, 2) }}</td>
                    <td style="text-align: center;">{{ $pur->qty }}</td>
                    <td style="text-align: center;">{{ $pur->qty }}</td>
                    <td></td>
                    <td></td>
                    <td style="text-align: center;">{{ $pur->status }}</td>
                </tr>
                @php $total_cost += $pur->total_cost; @endphp
                @endif
            @endforeach
            <tr>
                <th colspan="5" style="text-align: right;">TOTAL</th>
                <th colspan="1" style="text-align: left;">&#8369; {{ number_format($total_cost, 2) }}</th>
                <th colspan="5"></th>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="border-bottom: none;">Certified Correct by:</td>
                <td colspan="4" style="border-bottom: none;">Approved by:</td>
                <td colspan="3" style="border-bottom: none;">Verified by:</td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: center; border-top: none;">
                    <p><strong>LUCRECIA C. NICOLAS</strong><br>
                    <span style="border-top: 1px solid gray;">Signature Over Printed Name of Property Officer</span>
                    </p>
                </td>
                <td colspan="4" style="text-align: center; border-top: none;">
                    <p><br><strong>ERNIE T. UY, RN, JD</strong><br>
                    <span style="border-top: 1px solid gray;">Signature over Printed Name of Head of Agency</span><br>Entity or Authorized Representative
                    </p>
                </td>
                <td colspan="3" style="text-align: center; border-top: none;">
                    <p><br><br>
                    <span style="border-top: 1px solid gray;">Signature over Pinted Name of</span><br>COA Representative
                    </p>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
