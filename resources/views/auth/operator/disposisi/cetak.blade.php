<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Lembar Disposisi</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, sans-serif;
    font-size:12px;
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td,th{
    border:1px solid #000;
    padding:6px;
    vertical-align:top;
}

.center{
    text-align:center;
}

.kop h2{
    margin:0;
    font-size:20px;
}

.kop p{
    margin:2px 0;
    font-size:11px;
}

.judul{
    font-weight:bold;
    font-size:16px;
}

.keterangan{
    min-height:150px;
}

.ttd{
    height:80px;
}

.check{
    margin-bottom:5px;
}
</style>

</head>
<body>

<!-- HEADER -->

<table>
    <tr>
        <td width="15%" class="center">

            <img src="{{ asset('logo/logo.png') }}"
                 width="80">

        </td>

        <td class="center kop">

            <h2>PENGADILAN AGAMA BENGKALIS</h2>

            <p>
                Jl. Antara No.29 Bengkalis
            </p>

            <p>
                Kabupaten Bengkalis - Riau
            </p>

            <br>

            <div class="judul">
                LEMBAR DISPOSISI
            </div>

        </td>
    </tr>
</table>

<!-- DATA SURAT -->

<table>
    <tr>
        <td width="35%">
            Nomor Surat :
            <strong>
                {{ $disposisi->suratMasuk->no_surat }}
            </strong>
        </td>

        <td width="30%">
            Status :
            {{ ucfirst($disposisi->status) }}
        </td>

        <td>
            Tanggal Disposisi :
            {{ date('d-m-Y',strtotime($disposisi->tanggal_disposisi)) }}
        </td>
    </tr>

    <tr>
        <td>
            Asal Surat :
            {{ $disposisi->suratMasuk->asal_surat }}
        </td>

        <td>
            Sifat :
            {{ $disposisi->sifat }}
        </td>

        <td>
            No Agenda :
            {{ $disposisi->suratMasuk->no_agenda }}
        </td>
    </tr>

    <tr>
        <td colspan="3">
            Perihal :
            {{ $disposisi->suratMasuk->isi }}
        </td>
    </tr>
</table>

<!-- SIFAT -->

<table>
    <tr>
        <td width="50%" class="center">
            □ SANGAT SEGERA
        </td>

        <td class="center">
            □ SEGERA
        </td>
    </tr>
</table>

<!-- DISPOSISI -->

<table>
    <tr>

        <td width="50%">

            <strong>DISPOSISI KEPADA :</strong>

            <br><br>

            @if($disposisi->tujuan_1)
                ☑ {{ $disposisi->tujuan_1 }} <br>
            @endif

            @if($disposisi->tujuan_2)
                ☑ {{ $disposisi->tujuan_2 }} <br>
            @endif

            @if($disposisi->tujuan_3)
                ☑ {{ $disposisi->tujuan_3 }} <br>
            @endif

            @if($disposisi->tujuan_4)
                ☑ {{ $disposisi->tujuan_4 }} <br>
            @endif

        </td>

        <td>

            <strong>PETUNJUK :</strong>

            <br><br>

            □ Setuju sesuai ketentuan<br>
            □ Teliti dan pendapat<br>
            □ Untuk diketahui<br>
            □ Untuk perhatian<br>
            □ Edarkan<br>
            □ Bicarakan dengan saya<br>
            □ Jadwalkan<br>
            □ Simpan<br>
            □ Disiapkan<br>
            □ Harap diproses<br>
            □ Harap hadir / wakili<br>

        </td>

    </tr>

    <tr>

        <td colspan="2" class="keterangan">

            <strong>CATATAN :</strong>

            <br><br>

            {{ $disposisi->keterangan }}

        </td>

    </tr>

</table>

<!-- TTD -->

<table>

    <tr>

        <td width="50%">

            Tanggal Terima :

            <br><br><br>

            Diterima Oleh :

            <div class="ttd"></div>

        </td>

        <td>

            Bengkalis,
            {{ date('d-m-Y') }}

            <br><br>

            Pemberi Disposisi

<br><br>

<div class="ttd"></div>

_______________________

        </td>

    </tr>

</table>

<script>
window.print();
</script>

</body>
</html>
