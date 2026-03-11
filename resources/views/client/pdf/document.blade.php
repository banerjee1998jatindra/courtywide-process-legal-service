@php
use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Country Wide</title>
    <style>
        @media print {

            body,
            html {
                margin: 0;
                padding: 0;
            }

            * {
                box-sizing: border-box
            }
        }

        body,
        html {
            margin: 0;
            padding: 0;
        }

        table {
            width:98% !important;
            border-collapse: collapse !important;
            margin: 15px auto !important;
            padding: 0 !important;
        }
        
        table table{
            width:100% !important;
            border-collapse: collapse !important;
            margin: inherit !important;
            padding: 0 !important;
        }


        table th, table td {
            padding: 0 !important;
        }
    </style>
</head>

<body style="font-family: Verdana, Geneva, Tahoma, sans-serif; color:#333333; margin: 0; padding: 0; line-height: 1.3; background: #FFFFFF;">
    <table style="width:700px; margin:0 auto; border: none; font-size: 10px; ">
        <tr>
            <td>
                <table style="width: 700px; padding:0 0px;">
                    <tr>
                        <td><img src="{{ public_path('images/cwp-new-logo.png') }}" alt="Logo"
                                style="max-width: 300px; display: inline-block;"></td>
                        <td align="right">
                            <h2 style="display: inline-block; width:260px; font-size:15px; text-align: left">WORK ORDER: {{ isset($order->job_id) ? $order->job_id : 'NA' }}</h2>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 700px; padding:0px 0 0;">
                    <tr>
                        <td style="width: 50%; padding:6px 3px !important; border-radius: 8px; border: #ccc 4px solid; vertical-align: top;">
                            <table>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px !important; vertical-align: top; width:100px;">ORDER TYPE:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 0 !important;" id="palceby">{{ ucwords(str_replace('_', ' ', $order->order->order_type)) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px !important; vertical-align: top; width:100px;">PLACED BY:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 0 !important;" id="palceby">{{ isset($order->order->case->attorney) ? $order->order->case->attorney : 'NA' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px !important; vertical-align: top; width:100px;">PLACED ON:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 0px !important;" id="placeon">{{ isset($order->created_at) ? $order->created_at->format('Y-m-d') : 'NA' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px !important; vertical-align: top; width:100px;">SERVICE LEVEL:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 0px !important;" id="level">{{ isset($order->attempt_type) ? $order->attempt_type : 'NA' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px !important; vertical-align: top; width:100px;">VENDOR:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 0px !important;" id="vendor">{{ isset($order->server->name) ? $order->server->name : 'NA' }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td style=" width: 50%; padding:6px 3px !important; border-radius: 8px; border:#ccc 4px solid;vertical-align: top;">
                            <table>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px; vertical-align: top;">CASE #: </td>
                                <td  id="number" style="font-size: 9px;padding:0px 5px 0 5px;"><span style="font-weight: normal;">{{ isset($order->order->case->case_no) ? $order->order->case->case_no : 'NA' }}</span></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px; vertical-align: top;">COURT:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 5px;" id="jursidiction">
                                        {{ $jurisdictionName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px; vertical-align: top;">HRNG/DEPO:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 5px;" id="depo">{{ $order->hrg_depo != null ? $order->hrg_depo : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 10px;padding:0px 5px 0 5px; vertical-align: top;">DEPT/DIV:</td>
                                    <td style="font-size: 9px;padding:0px 5px 0 5px;" id="dept">{{ $order->dept_div != null ? $order->dept_div : 'N/A' }}</td>
                                </tr>
                            </table>
                        </td>
                        
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 700px">
                    @php
                    $date = Carbon::parse($order->attempt_date);
                    $time = Carbon::createFromFormat('H:i', $order->attempt_time);
                    @endphp
                    <tr>
                        <td>
                            <hr style="opacity:0.45; background-color: #ddd">
                            <h3 style="text-align: center; margin:5px 0; font-size: 18px; font-weight: bold;">{{ str_replace(' Service', '', $order->servee->attempt_type) }}: Attempt By: {{ !empty($date) && !empty($time) ? $date->format('l, F j, Y') . ' ' . $time->format('g:i a') : '' }}</h3>
                            <hr style="opacity:0.45;background-color: #ddd">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="width: 700px;  margin: 0;">
                                <tr>
                                    <td>
                                        <table style="width: 700px; margin: 0;">
                                            <tr>
                                                <td style="font-weight: bold; padding-right: 10px;font-size: 10px; width:50%;">
                                                RECIPIENT:  
                                                    <span id="to" style="display: block; margin:4px 0; border: #8d8d8d 1px solid; background:#F4F7FF; padding:6px 10px; font-weight: normal; font-size: 9px;;">{{ !empty($order->servee->p_t_serve) ? $order->servee->p_t_serve : 'N/A' }}</span>
                                                </td>
                                                <td style="font-weight: bold;padding-right: 10px; font-size: 10px; width:50%;">
                                                AGENT  FOR SERVICE:
                                                    <span id="agent" style="display: block;margin:4px 0; border: #8d8d8d 1px solid;  background:#F4F7FF; padding:6px 10px; font-weight: normal; font-size: 9px;;">{{ !empty($order->servee->agent) ? $order->servee->agent : 'N/A' }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td id="deliver" style="padding-right: 0px; padding-left: 5px; font-size: 10px;"><strong>DOCUMENT(S): </strong>
                                        <span style="display: block;margin:4px 0;  background:#F4F7FF;border: #8d8d8d 1px solid;  padding:6px 10px; font-weight: normal; font-size: 9px;;">
                                            @if ($order->order->order_type == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                @foreach ($order->order->order_files as $k => $doc)
                                                    {{ $doc->original_name }}@if (!$loop->last), @endif
                                                @endforeach                                                    
                                            @else
                                                @foreach ($order->servee->documents as $k => $doc)
                                                    {{ $doc->d_title }}@if (!$loop->last), @endif
                                                @endforeach                                                    
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style=" padding-right:0px; padding-left: 5px;"><strong>CLIENT'S INSTRUCTIONS: </strong>
                                        <span style="display: block;margin:4px 0;  background:#F4F7FF; border: #8d8d8d 1px solid; padding:6px 10px; font-weight: normal; font-size: 9px;;">
                                            {{ (!empty($order->instructions)) ? $order->instructions : 'N/A' }}
                                        </span>
                                    </td>

                                </tr>
                                <tr>
                                    <td>
                                        <hr style="opacity:0.45; background-color: #8d8d8d; margin: 3px 0;">
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table style="width: 700px; margin:5px 0 0;">
                                            <tr>
                                                <td style=" padding:0 5px 0 0; vertical-align: top;">
                                                    <strong style="text-transform: uppercase">{{ $order->address_type }} Address:</strong> <span style="display: block;margin:4px 0; background:#F4F7FF; border: #8d8d8d 1px solid; padding:6px 10px; font-weight: normal; font-size: 9px;">{{ $order->address }}{{ $order->unit ? ', ' . $order->unit : '' }}, {{ $order->city }}, {{ $order->state }} {{ $order->zip_code }} </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:0 5px 0 0; ">
                                                    <strong>NOTES TO FIELD AGENT</strong>
                                                    <span style="display: block;  margin:4px 0 0; background:#F4F7FF;border: #8d8d8d 1px solid;  padding:6px 10px; font-weight: normal; font-size: 9px;">&nbsp;{{ !empty($order->notes) ? $order->notes : 'N/A' }}</span> 
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 700px;margin:6px 0 0 !important; font-size: 9px;">
                    <thead>
                        <tr>
                            <td style="background: #8d8d8d; padding:4px 10px !important; color:#fff; width: 150px; font-weight: bold; font-size: 10px;">DATE/TIME </td>
                            <td colspan="3" style="background: #8d8d8d; padding:4px 10px !important; color:#fff; font-weight: bold; font-size: 10px;">STATUS UPDATES</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important; width: 150px;">&nbsp;</td>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important;" colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important; width: 150px;">&nbsp;</td>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important;" colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important; width: 150px;">&nbsp;</td>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important;" colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important; width: 150px;">&nbsp;</td>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important;" colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important; width: 150px;">&nbsp;</td>
                            <td style="background: #F4F7FF; border:#8d8d8d 1px solid; padding:4px 10px !important;" colspan="3">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <h4 style="margin:3px 0 2px;">SERVICE INFORMATION
                </h4>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 700px; margin: 0;">
                    <thead>
                        <tr>
                            <td style="background: #8d8d8d;  padding:4px 10px !important; color:#fff; width:150px; font-weight: bold;">DATE/TIME </td>
                            <td style="background: #8d8d8d; text-align: center;  padding:4px 10px !important; color:#fff; font-weight: bold; width:150px;">MANNER</td>
                            <td style="background: #8d8d8d;  padding:4px 10px !important;color:#fff; font-weight: bold;">PERSON SERVED</td>
                            <td style="background: #8d8d8d;  padding:4px 10px !important; color:#fff; font-weight: bold;">TITLE or RELATIONSHIP</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="background: #F4F7FF;border:#8d8d8d 1px solid;  padding:4px 10px !important;">&nbsp;</td>
                            <td style="background: #F4F7FF;border:#8d8d8d 1px solid;  padding:4px 10px !important;">&nbsp;</td>
                            <td style="background: #F4F7FF;border:#8d8d8d 1px solid;  padding:4px 10px !important;">&nbsp;</td>
                            <td style="background: #F4F7FF;border:#8d8d8d 1px solid;  padding:4px 10px !important;">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 700px; margin: 0;">
                    <tr style="">
                        <td style=" padding:4px 10px !important; border:#8d8d8d 1px solid; border-right: transparent !important; font-size: 9px; font-weight: bold; width: 50px;">Served At </td>
                        <td style="  padding:4px 10px !important; border:#8d8d8d 1px solid; width:150px; border-left: transparent !important;">
                        <span style="margin-left: 10px;"><span style="width: 10px; height:10px; border:#666 1px solid; margin:5px 5px 0;display: inline-block;"></span> Residence  </span> <span style="margin-left: 10px;"><span style="width: 10px; height:10px; border:#666 1px solid; margin:5px 5px 0;display: inline-block;"></span> Business </span>
                        </td>
                        <td style=" padding:4px 5px !important; border:#8d8d8d 1px solid; width:50px;font-size: 9px; font-weight: bold;">Description</td>
                        <td style=" padding:4px 10px !important; border:#8d8d8d 1px solid; background:#F4F7FF; font-weight: normal;  ">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="vertical-align: bottom; height:40px; font-weight: bold; font-size: 10px; padding-top:330px !important;  text-align: center">
                <small>{{ env('ADMIN_COMPANY_ADDRESS') }} | {{ env('ADMIN_PHONE') }} | {{ env('ADMIN_INFO_EMAIL') }}</small>
            </td>
        </tr>
    </table>
</body>

</html>