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
            border: 1px solid black;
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
                <th colspan="6" style="border-bottom: none; text-align: center;">
                    <p style="text-align: right; font-style: italic;">Appendix 71</p>
                </th>
            </tr>
            <tr>
                <th colspan="6" style="border-top: none; text-align: center;"><p>PROPERTY ACKNOWLEDGMENT RECEIPT</p></th>
            </tr>
            <tr>
                <th colspan="6" style="border-bottom: none; border-top: none;">Entity Name: </th>
            </tr>
            <tr>
                <th colspan="3" style="border-bottom: none; border-top: none; border-right: none;">Fund Cluster: </th>
                <th colspan="3" style="border-bottom: none; border-top: none; border-left: none;">PAR No:</th>
            </tr>
            <tr>
                <th rowspan="2" style="text-align: center;">Quantity</th>
                <th rowspan="2" style="text-align: center;">Unit</th>
                <th rowspan="2" style="text-align: center;">Description</th>
                <th rowspan="2" style="text-align: center;">Property</th>
                <th rowspan="2" style="text-align: center;">Date Acquired</th>
                <th rowspan="2" style="text-align: center;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php $total_cost = 0; @endphp
            @foreach($purchases as $pur)
                @if($pur->print_stat == 1)
                <tr>
                    <td style="text-align: center;">{{ $pur->qty }}</td>
                    <td style="text-align: center;">{{ $pur->unit }}</td>
                    <td>{{ $pur->item_descrip }}</td>
                    <td></td>
                    <td style="text-align: center;">{{ $formattedDate2 = date("F d, Y", strtotime($pur->date_acquired)); }}</td>
                    <td>&#8369;{{ number_format($pur->total_cost, 2) }}</td>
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
                    <br><p>________________________________<br>
                        <span >Signature Over Printed Name</span><br><br><br>
                        ________________________________<br>
                        Position/Office<br><br>Date

                    </p>
                </th>
                <th colspan="3" style="text-align: center;">
                    <p><br>
                        LUCRECIA C. NICOLAS<br>
                        <span style="border-top: 1px solid black;">Signature over Printed Name of Supply </span><br> Officer and/or Property Custodian<br><br>
                        _________________________<br>
                        <span>Position/Office</span><br><br>Date
                    </p>
                </th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
