<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use App\Models\ProjectPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeadtimeDataSeeder extends Seeder
{
    public function run(): void
    {
        $records = json_decode(<<<'JSON'
[
    {
        "no": 1,
        "project_code": "AJN02JSE01BSEP2",
        "customer": "PT Agrinas Jaladri Nusantara",
        "start_date": "2026-01-01",
        "end_date": "2026-03-08",
        "dates": {
            "RR": "2025-09-16",
            "PA": "2025-09-11",
            "GI": "2026-10-30",
            "PI": "2026-10-30"
        }
    },
    {
        "no": 2,
        "project_code": "BHI01BEK01BCLP2",
        "customer": "PT Baker Hughes Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-09-30",
        "dates": {
            "RR": "2025-09-03",
            "PA": "2026-01-28",
            "GI": "2026-07-02",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 3,
        "project_code": "BHI03PLM01BCLP2",
        "customer": "PT Baker Hughes Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-09-30",
        "dates": {
            "RR": null,
            "PA": "2026-01-28",
            "GI": "2026-07-02",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 4,
        "project_code": "BHI05CKD01BCLP2",
        "customer": "PT Baker Hughes Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-09-30",
        "dates": {
            "RR": null,
            "PA": "2026-01-28",
            "GI": "2026-07-02",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 5,
        "project_code": "QGA01CGK02BCLP2",
        "customer": "PT Citilink Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-06-10",
            "PA": "2025-06-13",
            "GI": "2026-06-09",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 6,
        "project_code": "JPC01SLP02BFRP1",
        "customer": "Jakarta Praise Community Church",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2025-12-18",
            "PA": "2025-12-15",
            "GI": "2026-05-12",
            "PI": "2025-12-15"
        }
    },
    {
        "no": 7,
        "project_code": "SMI01BEK01BCLP2",
        "customer": "PT SGMW Motor Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": null,
            "GI": "2026-04-17",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 8,
        "project_code": "SMI02BEK01BCLP2",
        "customer": "PT SGMW Motor Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": "2026-03-06",
            "GI": null,
            "PI": "2026-07-28"
        }
    },
    {
        "no": 9,
        "project_code": "SMI03BEK01BCLP2",
        "customer": "PT SGMW Motor Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": "2026-03-06",
            "GI": "2026-08-06",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 10,
        "project_code": "SMI05BEK01BCLP2",
        "customer": "PT SGMW Motor Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": "2026-03-06",
            "GI": "2026-08-06",
            "PI": "2026-04-15"
        }
    },
    {
        "no": 11,
        "project_code": "SMI06BEK01BCLP2",
        "customer": "PT SGMW Motor Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": null,
            "GI": "2026-08-06",
            "PI": "2026-07-02"
        }
    },
    {
        "no": 12,
        "project_code": "SSI04JSE01BCLP2",
        "customer": "PT SGMW Sales Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": null,
            "GI": "2026-08-06",
            "PI": "2026-07-02"
        }
    },
    {
        "no": 13,
        "project_code": "SSI08JSE01BCLP2",
        "customer": "PT SGMW Sales Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": "2026-01-06",
            "GI": "2026-08-06",
            "PI": "2026-11-23"
        }
    },
    {
        "no": 14,
        "project_code": "PIP03JBA01BCAP2",
        "customer": "PT PLN Indonesia Power",
        "start_date": "2026-01-01",
        "end_date": "2026-06-30",
        "dates": {
            "RR": "2026-02-03",
            "PA": "2026-03-12",
            "GI": "2026-01-27",
            "PI": "2026-01-27"
        }
    },
    {
        "no": 15,
        "project_code": "AGI07TBT01BCAP1",
        "customer": "PT Aero Globe Indonesia",
        "start_date": "2025-11-30",
        "end_date": "2026-03-31",
        "dates": {
            "RR": "2026-04-24",
            "PA": null,
            "GI": "2026-04-16",
            "PI": "2026-11-09"
        }
    },
    {
        "no": 16,
        "project_code": "AGI02ALL01BCAP1",
        "customer": "PT Aero Globe Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-04-23",
            "PA": "2026-04-16",
            "GI": "2026-04-16",
            "PI": "2026-09-04"
        }
    },
    {
        "no": 17,
        "project_code": "AGI01ALL01BCAP1",
        "customer": "PT Aero Globe Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-05-31",
        "dates": {
            "RR": "2026-04-23",
            "PA": "2026-04-16",
            "GI": "2026-04-16",
            "PI": "2026-05-19"
        }
    },
    {
        "no": 18,
        "project_code": "AJI10ALL01BCAP2",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "dates": {
            "RR": "2026-02-20",
            "PA": "2026-01-29",
            "GI": "2026-02-03",
            "PI": null
        }
    },
    {
        "no": 19,
        "project_code": "AJI11ALL01BCAP2",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "dates": {
            "RR": "2026-02-20",
            "PA": "2026-01-29",
            "GI": "2026-02-03",
            "PI": null
        }
    },
    {
        "no": 20,
        "project_code": "AJI17ALL01BCAP2",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "dates": {
            "RR": "2026-02-20",
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 21,
        "project_code": "AJI19ALL01BCAP2",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "dates": {
            "RR": "2026-02-20",
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 22,
        "project_code": "AJI20JDB01BCAP2",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "start_date": "2026-01-13",
        "end_date": "2026-04-12",
        "dates": {
            "RR": "2026-02-20",
            "PA": "2026-01-23",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 23,
        "project_code": "RAC01SAU04BSKOT",
        "customer": "Regent Aerospace Corporation",
        "start_date": null,
        "end_date": null,
        "dates": {
            "RR": "2026-01-09",
            "PA": null,
            "GI": null,
            "PI": "2026-09-21"
        }
    },
    {
        "no": 24,
        "project_code": "KOP01ALL01BCLP2",
        "customer": "PT Kopnuspos",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-03-04",
            "PA": "2026-03-04",
            "GI": "2026-02-27",
            "PI": null
        }
    },
    {
        "no": 25,
        "project_code": "KOP02ALL01BSEP2",
        "customer": "PT Kopnuspos",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-03-04",
            "PA": "2026-03-04",
            "GI": "2026-02-27",
            "PI": null
        }
    },
    {
        "no": 26,
        "project_code": "JJN03ALL01BCLP2",
        "customer": "PT Jalan-Jalan Nusantara",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-10-26",
            "PA": "2026-02-23",
            "GI": "2026-05-05",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 27,
        "project_code": "CMS01ALL01BCLP2",
        "customer": "PT Citra Multi Services",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-04-22",
            "PA": "2026-04-30",
            "GI": "2026-02-27",
            "PI": "2026-04-27"
        }
    },
    {
        "no": 28,
        "project_code": "LLI09CKR01BCAP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": null,
            "PA": "2026-01-08",
            "GI": "2026-11-09",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 29,
        "project_code": "LLI10CKR01BCAP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 30,
        "project_code": "SII07BEK01BCLP2",
        "customer": "PT SAIC Internasional Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-01-27",
            "PA": "2026-01-06",
            "GI": "2026-04-28",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 31,
        "project_code": "ACS08CGK01BCAP4",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-01-01",
        "end_date": "2028-12-31",
        "dates": {
            "RR": "2026-07-02",
            "PA": "2026-11-16",
            "GI": "2026-06-10",
            "PI": "2026-08-18"
        }
    },
    {
        "no": 32,
        "project_code": "BPR18ALL01BCAP2",
        "customer": "Bentoel Prima",
        "start_date": "2026-01-01",
        "end_date": "2026-02-28",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 33,
        "project_code": "AJI11ALL01BCAP2",
        "customer": "PT AICE Ice Cream Jatim Industry (PT Karya Pejuang Senyum)",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "dates": {
            "RR": "2026-04-16",
            "PA": null,
            "GI": "2026-04-08",
            "PI": null
        }
    },
    {
        "no": 34,
        "project_code": "GFP01ALL01BCAP2",
        "customer": "PT Griff Prima Abadi",
        "start_date": "2026-04-01",
        "end_date": "2026-06-30",
        "dates": {
            "RR": "2026-03-13",
            "PA": "2026-02-23",
            "GI": "2026-03-13",
            "PI": "2026-07-02"
        }
    },
    {
        "no": 35,
        "project_code": "GFP03ALL01BCAP2",
        "customer": "PT Griff Prima Abadi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-10-26",
            "PA": "2026-11-23",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 36,
        "project_code": "AEC01ALL01BCAP2",
        "customer": "PT Acmic Electronic",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-06-29",
            "PA": "2026-07-20",
            "GI": "2026-06-22",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 37,
        "project_code": "GEM03BDO01BCAP2",
        "customer": "PT Gerbang Edukasi Makmur",
        "start_date": "2026-01-31",
        "end_date": "2026-02-08",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 38,
        "project_code": "KMG01ROK01BSKP2",
        "customer": "Keumseong LLC",
        "start_date": "2026-02-01",
        "end_date": "2026-11-30",
        "dates": {
            "RR": "2026-01-30",
            "PA": "2026-03-06",
            "GI": "2026-05-12",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 39,
        "project_code": "JJN02ALL01BSEP2",
        "customer": "PT Jalan-Jalan Nusantara",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "dates": {
            "RR": "2026-10-26",
            "PA": "2026-02-23",
            "GI": "2026-05-05",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 40,
        "project_code": "SBC01ALL01BCAP2",
        "customer": "PT Siraj Badawi Cukup Rupiah",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "dates": {
            "RR": "2026-04-07",
            "PA": "2026-04-16",
            "GI": "2026-04-06",
            "PI": "2026-04-28"
        }
    },
    {
        "no": 41,
        "project_code": "ABB01JBA01BCLP2",
        "customer": "PT Anugerah Bangun Bersama",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "dates": {
            "RR": "2026-03-12",
            "PA": "2026-02-23",
            "GI": "2026-03-12",
            "PI": "2026-04-15"
        }
    },
    {
        "no": 42,
        "project_code": "ABB02JBA01BCLP2",
        "customer": "PT Anugerah Bangun Bersama",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "dates": {
            "RR": "2026-03-12",
            "PA": "2026-02-23",
            "GI": "2026-03-12",
            "PI": "2026-04-15"
        }
    },
    {
        "no": 43,
        "project_code": "BUD01ALL01BCAP2",
        "customer": "PT Buku Usaha Digital",
        "start_date": "2026-02-01",
        "end_date": "2026-04-30",
        "dates": {
            "RR": "2026-03-13",
            "PA": "2026-05-05",
            "GI": "2026-03-13",
            "PI": "2026-04-30"
        }
    },
    {
        "no": 44,
        "project_code": "BMC01BEK01BCLP2",
        "customer": "PT Braja Mukti Cakra",
        "start_date": "2026-02-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2025-11-11",
            "PA": "2026-07-20",
            "GI": "2026-08-03",
            "PI": "2026-07-20"
        }
    },
    {
        "no": 45,
        "project_code": "ACS01CGK01BCAP1",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-02-01",
        "end_date": "2028-12-31",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 46,
        "project_code": "ACS02CGK01BSEP2",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "dates": {
            "RR": "2026-11-09",
            "PA": "2026-08-18",
            "GI": null,
            "PI": "2026-08-18"
        }
    },
    {
        "no": 47,
        "project_code": "ACS04CGK01BCAP2",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-11-16",
            "GI": "2026-09-21",
            "PI": "2026-08-18"
        }
    },
    {
        "no": 48,
        "project_code": "ACS05SUB01BSEP2",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "dates": {
            "RR": null,
            "PA": "2026-11-16",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 49,
        "project_code": "ACS06CGK01BCAP2",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2025-02-01",
        "end_date": "2028-01-31",
        "dates": {
            "RR": "2025-09-18",
            "PA": "2025-08-07",
            "GI": "2026-08-18",
            "PI": null
        }
    },
    {
        "no": 50,
        "project_code": "ACS06CGK01BCAP2",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-11-16",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 51,
        "project_code": "STN01JSE01BCLP1",
        "customer": "PT Sabre Travel Network Indonesia",
        "start_date": "2026-03-01",
        "end_date": "2027-02-28",
        "dates": {
            "RR": "2026-06-04",
            "PA": "2026-10-12",
            "GI": "2026-03-04",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 52,
        "project_code": "STN02JSE01BSEP1",
        "customer": "PT Sabre Travel Network Indonesia",
        "start_date": "2026-03-01",
        "end_date": "2027-02-28",
        "dates": {
            "RR": "2026-06-03",
            "PA": "2026-03-12",
            "GI": "2026-03-04",
            "PI": "2026-06-05"
        }
    },
    {
        "no": 53,
        "project_code": "ASY02CGK01BCAP2",
        "customer": "PT Aero System Indonesia",
        "start_date": "2026-03-01",
        "end_date": "2027-02-28",
        "dates": {
            "RR": "2026-04-06",
            "PA": "2026-03-12",
            "GI": "2026-04-03",
            "PI": "2026-04-27"
        }
    },
    {
        "no": 54,
        "project_code": "GMF43CGK02BSKP1",
        "customer": "GMF Aero Asia (Pickle Fork)",
        "start_date": "2026-03-01",
        "end_date": "2026-05-31",
        "dates": {
            "RR": "2026-05-06",
            "PA": "2026-07-20",
            "GI": "2026-04-30",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 55,
        "project_code": "BDU05ALL01BCAP2",
        "customer": "PT Bentoel Distributor Utama",
        "start_date": "2026-03-02",
        "end_date": "2026-04-02",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 56,
        "project_code": "KKK01JSE01BCLP2",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "start_date": "2026-03-09",
        "end_date": "2026-08-08",
        "dates": {
            "RR": "2026-04-08",
            "PA": "2026-04-30",
            "GI": "2026-04-06",
            "PI": "2026-05-08"
        }
    },
    {
        "no": 57,
        "project_code": "KKK02JSE01BSEP2",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "start_date": "2026-03-09",
        "end_date": "2026-08-08",
        "dates": {
            "RR": "2026-04-15",
            "PA": "2026-04-30",
            "GI": "2026-04-06",
            "PI": "2026-05-08"
        }
    },
    {
        "no": 58,
        "project_code": "ASY01CGK01BCAP1",
        "customer": "PT Aero System Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2026-06-30",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-10-30",
            "GI": "2026-06-18",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 59,
        "project_code": "SII09BEK01BCLP2",
        "customer": "PT SAIC Internasional Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2027-12-31",
        "dates": {
            "RR": "2026-04-28",
            "PA": "2026-05-05",
            "GI": "2026-04-28",
            "PI": "2026-07-06"
        }
    },
    {
        "no": 60,
        "project_code": "LLI03JSE01BCLP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "dates": {
            "RR": null,
            "PA": "2026-07-20",
            "GI": "2026-11-09",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 61,
        "project_code": "LLI05CKR01BCAP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "dates": {
            "RR": "2026-11-16",
            "PA": "2026-11-09",
            "GI": "2026-09-28",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 62,
        "project_code": "LLI06CKR01BCAP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-11-16",
            "PA": "2026-11-09",
            "GI": "2026-09-28",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 63,
        "project_code": "LLI01CKR01BCLP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "dates": {
            "RR": null,
            "PA": "2026-07-20",
            "GI": null,
            "PI": "2026-07-28"
        }
    },
    {
        "no": 64,
        "project_code": "LLI02CKR01BCLP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "dates": {
            "RR": null,
            "PA": "2026-11-09",
            "GI": "2026-11-09",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 65,
        "project_code": "IMG01ALL01BCAP2",
        "customer": "PT Indo Mai Go",
        "start_date": "2026-04-06",
        "end_date": "2026-10-05",
        "dates": {
            "RR": "2026-05-07",
            "PA": "2026-07-20",
            "GI": "2026-04-30",
            "PI": "2026-04-30"
        }
    },
    {
        "no": 66,
        "project_code": "WJA01HLP01BCAP1",
        "customer": "PT Wira Jasa Angkasa",
        "start_date": "2026-04-15",
        "end_date": "2026-11-30",
        "dates": {
            "RR": "2026-06-02",
            "PA": "2026-07-20",
            "GI": "2026-05-19",
            "PI": "2026-05-19"
        }
    },
    {
        "no": 67,
        "project_code": "WJA01HLP01BCAP1",
        "customer": "PT Wira Jasa Angkasa",
        "start_date": "2026-04-15",
        "end_date": "2027-09-30",
        "dates": {
            "RR": "2026-10-30",
            "PA": null,
            "GI": null,
            "PI": "2026-10-26"
        }
    },
    {
        "no": 68,
        "project_code": "GIA06CGK01BCAP1",
        "customer": "PT Garuda Indonesia",
        "start_date": "2026-04-22",
        "end_date": "2026-04-27",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 69,
        "project_code": "STN03SUB01BCAP1",
        "customer": "PT Sabre Travel Network Indonesia",
        "start_date": "2025-09-01",
        "end_date": "2026-08-31",
        "dates": {
            "RR": "2026-06-09",
            "PA": null,
            "GI": "2026-06-05",
            "PI": "2026-08-06"
        }
    },
    {
        "no": 70,
        "project_code": "CKI01JDB01BCAP1",
        "customer": "PT Krayon Konsultan Indo",
        "start_date": "2026-11-01",
        "end_date": "2027-04-30",
        "dates": {
            "RR": "2026-06-29",
            "PA": "2026-07-20",
            "GI": "2026-06-19",
            "PI": "2026-07-02"
        }
    },
    {
        "no": 71,
        "project_code": "LLI07CKR02BCAP2",
        "customer": "PT Linfox Logistics Indonesia",
        "start_date": "2026-05-01",
        "end_date": "2027-12-31",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": "2026-08-06",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 72,
        "project_code": "APR03ALLOTOTSOT",
        "customer": "PT Aneka Petroindo Raya",
        "start_date": "2026-05-13",
        "end_date": "2026-06-13",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": "2026-08-03",
            "PI": null
        }
    },
    {
        "no": 73,
        "project_code": "GFP03ALL01BCAP2",
        "customer": "PT Griff Prima Abadi",
        "start_date": "2026-05-27",
        "end_date": "2026-06-02",
        "dates": {
            "RR": null,
            "PA": "2026-10-26",
            "GI": "2026-09-21",
            "PI": null
        }
    },
    {
        "no": 74,
        "project_code": "AJC02ALL01BCAP1",
        "customer": "PT Aerojasa Cargo",
        "start_date": "2026-06-01",
        "end_date": "2027-05-31",
        "dates": {
            "RR": null,
            "PA": "2026-07-01",
            "GI": "2026-08-06",
            "PI": "2026-06-09"
        }
    },
    {
        "no": 75,
        "project_code": "PLI02TNG01BSEP2",
        "customer": "PT Pos Logistik Indonesia",
        "start_date": "2026-06-01",
        "end_date": "2027-05-31",
        "dates": {
            "RR": "2026-07-20",
            "PA": "2026-07-20",
            "GI": "2026-07-20",
            "PI": "2026-07-20"
        }
    },
    {
        "no": 76,
        "project_code": "APR03ALLOTOTSOT",
        "customer": "PT Aneka Petroindo Raya",
        "start_date": "2026-06-01",
        "end_date": "2026-06-30",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": "2026-10-30"
        }
    },
    {
        "no": 77,
        "project_code": "APR01ALL01BCAP2",
        "customer": "PT Aneka Petroindo Raya",
        "start_date": "2026-07-01",
        "end_date": "2027-06-30",
        "dates": {
            "RR": "2026-08-06",
            "PA": "2026-08-18",
            "GI": "2026-08-03",
            "PI": "2026-02-07"
        }
    },
    {
        "no": 78,
        "project_code": "MTI03TNG01BSEP2",
        "customer": "PT Multi Terminal Indonesia",
        "start_date": "2026-07-01",
        "end_date": "2027-05-31",
        "dates": {
            "RR": null,
            "PA": "2026-10-12",
            "GI": "2026-09-04",
            "PI": "2026-09-04"
        }
    },
    {
        "no": 79,
        "project_code": "PIP04JBA01BCAP2",
        "customer": "PT PLN Indonesia Power",
        "start_date": "2026-07-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-09-01",
            "PA": "2026-03-12",
            "GI": "2026-06-23",
            "PI": "2026-06-23"
        }
    },
    {
        "no": 80,
        "project_code": "GFP01ALL01BCAP2",
        "customer": "PT Griff Prima Abadi",
        "start_date": "2026-07-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-11-23",
            "PA": "2026-10-26",
            "GI": "2026-09-21",
            "PI": "2026-09-28"
        }
    },
    {
        "no": 81,
        "project_code": "ASM01PLM01BCAP2",
        "customer": "PT Andalan Samudera Megatrans",
        "start_date": "2026-07-25",
        "end_date": "2027-07-24",
        "dates": {
            "RR": "2026-08-03",
            "PA": "2026-10-12",
            "GI": "2026-07-20",
            "PI": "2026-07-28"
        }
    },
    {
        "no": 82,
        "project_code": "STE01ALL01BCAP2",
        "customer": "PT XL Smart Telecom Sejahtera",
        "start_date": "2026-08-01",
        "end_date": "2027-07-31",
        "dates": {
            "RR": "2026-09-21",
            "PA": "2026-09-21",
            "GI": "2026-09-04",
            "PI": "2026-09-01"
        }
    },
    {
        "no": 83,
        "project_code": "KBI03MED01BCAP2",
        "customer": "PT Kalista Biru Nusantara",
        "start_date": "2026-08-05",
        "end_date": "2026-08-04",
        "dates": {
            "RR": "2026-10-19",
            "PA": "2026-10-19",
            "GI": "2026-09-28",
            "PI": "2026-09-28"
        }
    },
    {
        "no": 84,
        "project_code": "KSH01JTI01BCAP2",
        "customer": "PT Kalista Soter Hastia",
        "start_date": "2026-08-05",
        "end_date": "2026-08-04",
        "dates": {
            "RR": "2026-10-19",
            "PA": "2026-10-19",
            "GI": "2026-09-28",
            "PI": null
        }
    },
    {
        "no": 85,
        "project_code": "KSH02IKN01BCAP2",
        "customer": "PT Kalista Soter Hastia",
        "start_date": "2026-08-05",
        "end_date": "2026-08-04",
        "dates": {
            "RR": "2026-10-19",
            "PA": "2026-10-19",
            "GI": "2026-09-28",
            "PI": "2026-09-28"
        }
    },
    {
        "no": 86,
        "project_code": "KSH05PKU01BCAP2",
        "customer": "PT Kalista Soter Hastia",
        "start_date": "2026-08-05",
        "end_date": "2026-08-04",
        "dates": {
            "RR": "2026-10-19",
            "PA": "2026-10-19",
            "GI": "2026-09-28",
            "PI": "2026-09-28"
        }
    },
    {
        "no": 87,
        "project_code": "KKK01JSE01BCLP2",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "start_date": "2026-08-09",
        "end_date": "2027-08-08",
        "dates": {
            "RR": "2026-10-26",
            "PA": "2026-11-16",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 88,
        "project_code": "KKK02JSE01BSEP2",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "start_date": "2026-08-09",
        "end_date": "2027-08-08",
        "dates": {
            "RR": "2026-10-26",
            "PA": "2026-11-16",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 89,
        "project_code": "AWS01ALL01BCAP1",
        "customer": "PT Aerowisata",
        "start_date": "2026-08-29",
        "end_date": "2026-09-30",
        "dates": {
            "RR": null,
            "PA": "2026-10-30",
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 90,
        "project_code": "BAJ01TNG01BCLP2",
        "customer": "PT Bahtera Adi Jaya",
        "start_date": "2026-09-17",
        "end_date": "2026-09-19",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-09-21",
            "GI": "2026-09-21",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 91,
        "project_code": "CFD01ALL01BCAP2",
        "customer": "PT Cablenet Fiber Data",
        "start_date": "2026-09-15",
        "end_date": "2027-09-14",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-10-30",
            "GI": "2026-09-28",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 92,
        "project_code": "ACS09CGK01BCAP1",
        "customer": "PT Aerofood Indonesia",
        "start_date": "2026-09-01",
        "end_date": "2027-07-31",
        "dates": {
            "RR": "2026-11-09",
            "PA": null,
            "GI": null,
            "PI": "2026-10-30"
        }
    },
    {
        "no": 93,
        "project_code": "GMF12CGK01BSKP2",
        "customer": "PT GMF Aeroasia, Tbk.",
        "start_date": "2026-10-01",
        "end_date": "2027-04-01",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 94,
        "project_code": "BHI01BEK01BCLP2",
        "customer": "Baker Hughes Indonesia",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "dates": {
            "RR": null,
            "PA": "2026-10-12",
            "GI": "2026-09-21",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 95,
        "project_code": "BHI03PLM01BCLP2",
        "customer": "Baker Hughes Indonesia",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-10-12",
            "GI": "2026-09-21",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 96,
        "project_code": "BHI05CKD01BCLP2",
        "customer": "Baker Hughes Indonesia",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-10-12",
            "GI": "2026-09-21",
            "PI": "2026-09-21"
        }
    },
    {
        "no": 97,
        "project_code": "GFP03ALL01BCAP2",
        "customer": "PT Griff Prima Abadi",
        "start_date": "2026-10-14",
        "end_date": "2026-10-18",
        "dates": {
            "RR": null,
            "PA": "2026-09-21",
            "GI": "2026-08-06",
            "PI": "2026-09-28"
        }
    },
    {
        "no": 98,
        "project_code": "FOI01ALL01BCAP2",
        "customer": "PT Float Oat Indonesia",
        "start_date": "2026-10-15",
        "end_date": "2026-11-06",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-11-09",
            "GI": "2026-09-21",
            "PI": "2026-09-28"
        }
    },
    {
        "no": 99,
        "project_code": "DAI01JSE01BCAP2",
        "customer": "PT Dassault Aviation Indonesia",
        "start_date": "2026-10-28",
        "end_date": "2027-04-27",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-11-09",
            "GI": "2026-10-12",
            "PI": "2026-10-12"
        }
    },
    {
        "no": 100,
        "project_code": "BAJ02TNG01BCLP2",
        "customer": "PT Bahtera Adi Jaya",
        "start_date": "2026-10-19",
        "end_date": "2026-10-25",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-11-09",
            "GI": "2026-10-19",
            "PI": "2026-10-26"
        }
    },
    {
        "no": 101,
        "project_code": "ETA01HLP01BCAP1",
        "customer": "PT Ekspres Transportasi Antarbenua",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-11-23",
            "GI": "2026-10-19",
            "PI": "2026-10-26"
        }
    },
    {
        "no": 102,
        "project_code": "WAD01HLP01BCAP1",
        "customer": "PT Wira Adirajasa Dirgantara",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "dates": {
            "RR": "2026-10-30",
            "PA": "2026-10-30",
            "GI": "2026-10-19",
            "PI": "2026-10-26"
        }
    },
    {
        "no": 103,
        "project_code": "KSH05DEP01BCAP2",
        "customer": "PT Kalista Soter Hastia",
        "start_date": "2026-10-23",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-10-30",
            "PA": null,
            "GI": "2026-10-26",
            "PI": null
        }
    },
    {
        "no": 104,
        "project_code": "KMI07DEP01BCAP2",
        "customer": "PT Kalista Mobilitas Indonesia",
        "start_date": "2026-10-23",
        "end_date": "2026-12-31",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": "2026-11-16",
            "PI": "2026-11-23"
        }
    },
    {
        "no": 105,
        "project_code": "KSH06TGS01BCAP2",
        "customer": "PT Kalista Soter Hastia",
        "start_date": "2026-10-26",
        "end_date": "2026-11-25",
        "dates": {
            "RR": "2026-10-30",
            "PA": null,
            "GI": "2026-10-26",
            "PI": "2026-10-30"
        }
    },
    {
        "no": 106,
        "project_code": "KMI08DEP01BCAP2",
        "customer": "PT Kalista Mobilitas Indonesia",
        "start_date": "2026-10-28",
        "end_date": "2026-12-31",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": "2026-11-16",
            "PI": "2026-11-23"
        }
    },
    {
        "no": 107,
        "project_code": "APR03ALLOTOTSOT",
        "customer": "PT Aneka Petroindo Raya",
        "start_date": "2026-10-01",
        "end_date": "2026-11-01",
        "dates": {
            "RR": null,
            "PA": "2026-11-23",
            "GI": "2026-08-03",
            "PI": "2026-10-30"
        }
    },
    {
        "no": 108,
        "project_code": "GMF45CGK01BCAP2",
        "customer": "PT GMF Aeroasia, Tbk",
        "start_date": "2026-11-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": "2026-11-09",
            "PA": "2026-11-23",
            "GI": "2026-10-26",
            "PI": null
        }
    },
    {
        "no": 109,
        "project_code": "GMF46CGK02BSKP2",
        "customer": "PT GMF Aeroasia, Tbk",
        "start_date": "2026-11-01",
        "end_date": "2026-12-31",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": null,
            "PI": null
        }
    },
    {
        "no": 110,
        "project_code": "BAP01BEK01BCLP2",
        "customer": "PT Bakrie Autoparts",
        "start_date": "2026-11-01",
        "end_date": "2027-10-27",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": "2026-11-16",
            "PI": null
        }
    },
    {
        "no": 111,
        "project_code": "GFP03ALL01BCAP2",
        "customer": "PT Griff Prima Abadi",
        "start_date": "2026-11-06",
        "end_date": "2026-11-08",
        "dates": {
            "RR": null,
            "PA": null,
            "GI": "2026-10-26",
            "PI": null
        }
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);

        $byCode = [];
        foreach ($records as $rec) {
            $byCode[$rec['project_code']][] = $rec;
        }

        $docTypes = DocumentType::query()
            ->whereIn('code', ['RR', 'PA', 'GI', 'PI'])
            ->get()
            ->keyBy('code');

        $periods = ProjectPeriod::with(['project', 'documents'])
            ->orderBy('project_id')
            ->orderBy('period_number')
            ->get();

        $matchedPeriods = 0;
        $updatedDocs = 0;

        DB::transaction(function () use ($periods, $byCode, $docTypes, &$matchedPeriods, &$updatedDocs) {
            foreach ($periods as $period) {
                $code = trim((string) ($period->project?->project_code ?? ''));
                if ($code === '' || empty($byCode[$code])) {
                    continue;
                }

                $candidates = $byCode[$code];
                $pStart = $period->start_date?->format('Y-m-d');
                $pEnd = $period->end_date?->format('Y-m-d');

                $matched = null;
                if (count($candidates) === 1) {
                    $matched = $candidates[0];
                } else {
                    foreach ($candidates as $cand) {
                        if ($cand['start_date'] === $pStart && $cand['end_date'] === $pEnd) {
                            $matched = $cand;
                            break;
                        }
                    }
                    if (!$matched) {
                        foreach ($candidates as $cand) {
                            if ($cand['start_date'] === $pStart) {
                                $matched = $cand;
                                break;
                            }
                        }
                    }
                    if (!$matched) {
                        $idx = max(0, ($period->period_number - 1));
                        $matched = $candidates[$idx] ?? $candidates[0];
                    }
                }

                if (!$matched) {
                    continue;
                }

                $matchedPeriods++;

                // Hanya mengambil tanggal upload dokumen (RR, PA, GI, PI).
                // Data master proyek (nama proyek, project code, start_date, end_date)
                // tetap mengikuti database dari BusinessComplianceProjectSeeder.
                $docsByTypeId = $period->documents->keyBy('document_type_id');

                foreach (['RR', 'PA', 'GI', 'PI'] as $docCode) {
                    $docType = $docTypes->get($docCode);
                    if (!$docType) {
                        continue;
                    }

                    $doc = $docsByTypeId->get($docType->id);
                    if (!$doc) {
                        continue;
                    }

                    $completedAt = $matched['dates'][$docCode] ?? null;
                    $doc->update(['completed_at' => $completedAt]);
                    if ($completedAt !== null) {
                        $updatedDocs++;
                    }
                }
            }
        });

        $this->command?->info(
            "Leadtime seed selesai: {$matchedPeriods} periode master cocok, {$updatedDocs} tanggal upload dokumen diperbarui (tanpa mengubah data master proyek/periode)."
        );
    }
}