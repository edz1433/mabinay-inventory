<!DOCTYPE html>
<html>
<head>
    <style>
        @media print {
            @page {
                size: 8.5in 13in portrait;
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
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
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
                <th colspan="7" style="border-bottom: none; text-align: center;">
                    <p>Republic of the Philippines<br>
                    Province of Negros Oriental<br>
                    Municipality of Mabinay</p>
                </th>
            </tr>
            <tr>
                <th colspan="7" style="text-align: center;"><p>INVENTORY CUSTODIAN  SLIP</p></th>
            </tr>
            <tr>
                <th colspan="3" style="border-bottom: none; border-top: none; border-right: none;">Entity Name: </th>
                <th colspan="2" style="border: none;">Division: </th>
                <th colspan="2" style="border-bottom: none; border-top: none; border-left: none;"></th>
            </tr>
            <tr>
                <th colspan="3" style="border-bottom: none; border-top: none; border-right: none;">Fund Cluster: </th>
                <th colspan="2"  style="border: none;">Office: </th>
                <th colspan="2" style="border-bottom: none; border-top: none; border-left: none;">ICS No:</th>
            </tr>
            <tr>
                <th rowspan="2" style="text-align: center;">Quantity</th>
                <th rowspan="2" style="text-align: center;">Unit</th>
                <th colspan="2" style="text-align: center;">Amount</th>
                <th rowspan="2" style="text-align: center;">Description</th>
                <th rowspan="2" style="text-align: center;">Inventory<br>Item No.</th>
                <th rowspan="2" style="text-align: center;">Estimated<br>Useful Life</th>
            </tr>
            <tr>
                <th>Unit Cost</th>
                <th>Total Cost</th>
            </tr>
        </thead>
        <tbody>
            @php $total_cost = 0; @endphp
            @foreach($purchases as $pur)
                @if($pur->print_stat == 1)
                <tr>
                    <td style="text-align: center;">{{ $pur->qty }}</td>
                    <td style="text-align: center;">{{ $pur->unit }}</td>
                    <td>&#8369;{{ number_format($pur->total_cost, 2) }}</td>
                    <td>{{ $pur->item_descrip }}</td>
                    <td>{{ $pur->property_no_generated }}</td>
                    <td></td>
                    <td></td>
                </tr>
                @php $total_cost += $pur->total_cost; @endphp
                @endif
            @endforeach
            <tr>
                <th colspan="7" style="text-align: left;">Purpose:<br><br></th>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4">Received  from:</th>
                <th colspan="3">Received  by:</th>
            </tr>
            <tr>
                <th colspan="4" style="text-align: center;">
                    <p>LUCRECIA C. NICOLAS<br>
                        <span style="border-top: 1px solid black;">Signature Over Printed Name</span><br><br>
                        <span style="border-bottom: 1px solid black;">General Services Officer/GSO</span><br>
                        Position/Office<br><br>Date

                    </p>
                </th>
                <th colspan="3" style="text-align: center;">
                    <p><br>
                        <span style="border-top: 1px solid black;">Signature Over Printed Name</span><br><br>
                        _________________________<br>
                        <span>Position/Office</span><br><br>Date
                    </p>
                </th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
