<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nomor Faktur - {{ $response[0]->invoice_number }}</title>
    <style>
        .page-break {
            page-break-after: always;
        }

        @font-face {
            font-family: "Halyard Text";
            src: url({{ storage_path("fonts/halyard/HalyardText-Reg 2.otf") }}) format("truetype");
        }


        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-Bd 2.otf") }}) format("truetype");
          font-weight: bold;
        }

        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-It 2.otf") }}) format("truetype");
          font-style: italic, oblique;
        }

        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-Bd-It 2.otf") }}) format("truetype");
          font-weight: bold;
          font-style: italic, oblique;
        }

        html {
            -webkit-text-size-adjust: 100%;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
        }

        body {
            margin-top: 2.5cm;
            margin-left: 1cm;
            margin-right: 1cm;
            background: white;
            color: black;
            font-family: "Halyard Text";
            line-height: 1;
            font-size: 11pt;
        }

        /** Define the header rules **/
        header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            margin-left: 1cm;
            margin-right: 1cm;
        }

        /** Define the header rules **/

        .font-weight-bold {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .table {
            width: 100%;
            font-size: 13px;
        }

        .table th {
            padding: 5px;
        }

        .table td {
            padding: 5px;
            vertical-align: text-top;
        }

        .table-bordered {
            border: 1px solid #000;
            border-collapse: collapse;
        }

        .table-bordered td, .table-bordered th {
            border: 1px solid #000;
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .mt-5 {
            margin-top: 3rem;
        }

        .w-100 {
            width: 100%;
        }

        /* invoice box */

			.invoice-box table {
				width: 100%;
				line-height: inherit;
				text-align: left;
			}

			.invoice-box table td {
				padding: 5px;
				vertical-align: top;
			}

			.invoice-box table tr td:nth-child(2) {
				text-align: right;
			}

			.invoice-box table tr.top table td {
				padding-bottom: 20px;
			}

			.invoice-box table tr.top table td.title {
				font-size: 45px;
				line-height: 45px;
				color: #333;
			}

			.invoice-box table tr.information table td {
				padding-bottom: 40px;
			}

			.invoice-box table tr.heading td {
				background: #2b3e81;
                color: white;
				border-bottom: 1px solid #ddd;
				font-weight: bold;
                text-align: center;
			}

			.invoice-box table tr.details td {
				padding-bottom: 20px;
			}

			.invoice-box table tr.item td {
				border-bottom: 1px solid #eee;
                text-align: left;
			}

			.invoice-box table tr.total td:nth-child(2) {
				border-top: 2px solid #eee;
				font-weight: bold;
			}

			@media only screen and (max-width: 600px) {
				.invoice-box table tr.top table td {
					width: 100%;
					display: block;
					text-align: center;
				}

				.invoice-box table tr.information table td {
					width: 100%;
					display: block;
					text-align: center;
				}
			}

			/** RTL **/
			.invoice-box.rtl {
				direction: rtl;
				font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
			}

			.invoice-box.rtl table {
				text-align: right;
			}

			.invoice-box.rtl table tr td:nth-child(2) {
				text-align: left;
			}
        /* end invoice box */

        /** Define the footer rules **/
        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            font-size: 14px;
        }

    </style>
</head>
<body>
    <header>
        <img style="max-width: 100%" src="{{ public_path('assets/img/header.png') }}" alt="Header">
    </header>
    <div class="invoice-box">
			<table cellpadding="0" cellspacing="0">
				<tr class="top">
					<td colspan="2">
						<table>
							<tr>
								<td>
                                    <b>WSC</b> (warehouse system campus) <br>
									Nomor Faktur :<b> {{ $response[0]->invoice_number }}</b><br />
									Tanggal Pesan: <b>{{ tgl(date('Y-m-d',strtotime($response[0]->created_at))) }}</b><br />
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr class="information">
					<td colspan="2">
                        <table>
							<tr>
								<td>
                                    <b>DITUNJUKAN UNTUK</b><br />
									{{ $response[0]->user->name }}<br />
									{{ $response[0]->user->mapping_employee_user->employment_status_history->employee_identify_number ?? '-' }}<br />
                  {{ $response[0]->user->mapping_employee_user->employee->position_history->position->detail_name ?? '-' }}
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr class="heading">
					<td>Info Barang</td>
                    <td>Kategori Barang</td>
					<td>Jumlah Barang</td>
				</tr>
				@foreach ($response[0]->detail as $item)
                <tr class="item">
                    <td><b>{{ $item->warehouse->product_name }} </b><br /> <small>{{ $item->warehouse->product_detail }}</small></td>
                    <td style="text-align: center">{{ $item->warehouse->category->category_name }}</td>
                    <td style="text-align: center">{{ $item->quantity }} {{ $item->warehouse->units->unit_name ?? '-'}}</td>
                </tr>
                @endforeach
			</table>
      <table width="100%">
          <tbody>
              <tr>
                  <td style="text-align: center; vertical-align: top;" width="50%"> </td>
                  <td style="text-align: center; vertical-align: top;" width="50%">
                      <p>{!! $qrcode !!}</p>
                  </td>
              </tr>
          </tbody>
      </table>
      <div>
        @if ($response[0]->reason != NULL)
        pesan: {!! $response[0]->reason !!}
        @endif
      </div>
		</div>
</body>
</html>
