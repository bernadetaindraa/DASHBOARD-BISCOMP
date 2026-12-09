<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use App\Models\Project;
use App\Models\ProjectPeriod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BusinessComplianceProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Data diambil dari Excel Business Compliance terbaru (95 baris).
        $rows = json_decode(<<<'JSON'
[
    {
        "source_row": 1,
        "group": "NGA",
        "customer": "PT Anugerah Bangun Bersama",
        "project_code": "ABB01JBA01BCLP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 2,
        "group": "GA",
        "customer": "PT Aerofood Indonesia",
        "project_code": "ACS08CGK01BCAP4",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-01-01",
        "end_date": "2028-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 3,
        "group": "GA",
        "customer": "PT Aero Globe Indonesia",
        "project_code": "AGI01ALL01BCAP1",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-27",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 4,
        "group": "GA",
        "customer": "PT Aero Globe Indonesia",
        "project_code": "AGI02ALL01BCAP1",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-27",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 5,
        "group": "NGA",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "project_code": "AJI10ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 6,
        "group": "NGA",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "project_code": "AJI11ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-03-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 7,
        "group": "NGA",
        "customer": "PT AICE Ice Cream Jatim Industry",
        "project_code": "AJI20JDB01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-13",
        "end_date": "2026-04-12",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "not_uploaded",
            "RR": "verified",
            "PA": "verified",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 8,
        "group": "GA",
        "customer": "PT Aero System Indonesia",
        "project_code": "ASY01CGK01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-04-01",
        "end_date": "2026-06-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 9,
        "group": "GA",
        "customer": "PT Aero System Indonesia",
        "project_code": "ASY02CGK01BCAP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-03-01",
        "end_date": "2027-02-28",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 10,
        "group": "NGA",
        "customer": "PT Baker Hughes Indonesia",
        "project_code": "BHI01BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 11,
        "group": "NGA",
        "customer": "PT Baker Hughes Indonesia",
        "project_code": "BHI03PLM01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 12,
        "group": "NGA",
        "customer": "PT Baker Hughes Indonesia",
        "project_code": "BHI05CKD01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 13,
        "group": "NGA",
        "customer": "PT Kopnuspos",
        "project_code": "KOP01ALL01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 14,
        "group": "NGA",
        "customer": "PT Kopnuspos",
        "project_code": "KOP02ALL01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 15,
        "group": "NGA",
        "customer": "PT Jalan-Jalan Nusantara",
        "project_code": "JJN02ALL01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 16,
        "group": "NGA",
        "customer": "PT Jalan-Jalan Nusantara",
        "project_code": "JJN03ALL01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 17,
        "group": "NGA",
        "customer": "PT Citra Multi Services",
        "project_code": "CMS01ALL01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 18,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI09CKR01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "pending",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 19,
        "group": "GA",
        "customer": "PT Citilink Indonesia",
        "project_code": "QGA01CGK02BCLP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 20,
        "group": "NGA",
        "customer": "PT SGMW Motor Indonesia",
        "project_code": "SMI01BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 21,
        "group": "NGA",
        "customer": "PT SGMW Motor Indonesia",
        "project_code": "SMI02BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 22,
        "group": "NGA",
        "customer": "PT SGMW Motor Indonesia",
        "project_code": "SMI03BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 23,
        "group": "NGA",
        "customer": "PT SGMW Sales Indonesia",
        "project_code": "SSI04JSE01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 24,
        "group": "NGA",
        "customer": "PT SGMW Motor Indonesia",
        "project_code": "SMI05BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 25,
        "group": "NGA",
        "customer": "PT SGMW Motor Indonesia",
        "project_code": "SMI06BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 26,
        "group": "NGA",
        "customer": "PT SAIC Internasional Indonesia",
        "project_code": "SII07BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 27,
        "group": "NGA",
        "customer": "PT SGMW Sales Indonesia",
        "project_code": "SSI08JSE01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 28,
        "group": "NGA",
        "customer": "PT SAIC Internasional Indonesia",
        "project_code": "SII09BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": null,
        "end_date": null,
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 29,
        "group": "NGA",
        "customer": "PT Sabre Travel Network Indonesia",
        "project_code": "STN01JSE01BCLP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2025-03-01",
        "end_date": "2026-02-28",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 30,
        "group": "NGA",
        "customer": "PT Sabre Travel Network Indonesia",
        "project_code": "STN02JSE01BSEP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-03-01",
        "end_date": "2027-02-28",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 31,
        "group": "NGA",
        "customer": "PT Sabre Travel Network Indonesia",
        "project_code": "STN03SUB01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2025-09-01",
        "end_date": "2026-08-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 32,
        "group": "NGA",
        "customer": "Jakarta Praise Community Church",
        "project_code": "JPC01SLP02BFRP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 33,
        "group": "NGA",
        "customer": "PLN Indonesia Power",
        "project_code": "PIP03JBA01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-01-01",
        "end_date": "2026-06-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 34,
        "group": "NGA",
        "customer": "PT Griff Prima Abadi",
        "project_code": "GFP01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-04-01",
        "end_date": "2026-06-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 35,
        "group": "NGA",
        "customer": "PT Agrinas Jaladri Nusantara",
        "project_code": "AJN02JSE01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-03-08",
        "project_status": "Tidak Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 36,
        "group": "NGA",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "project_code": "KKK01JSE01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-03-09",
        "end_date": "2026-08-08",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 37,
        "group": "NGA",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "project_code": "KKK02JSE01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-03-09",
        "end_date": "2026-08-08",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 38,
        "group": "NGA",
        "customer": "Keumseong LLC",
        "project_code": "KMG01ROK01BSKP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": null,
        "end_date": null,
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 39,
        "group": "NGA",
        "customer": "Regent Aerospace Corporation",
        "project_code": "RAC01SAU04BSKOT",
        "year": 2026,
        "ams": "Faisal",
        "start_date": null,
        "end_date": null,
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "not_uploaded",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 40,
        "group": "NGA",
        "customer": "PT Siraj Badawi Cukup Rupiah",
        "project_code": "SBC01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 41,
        "group": "NGA",
        "customer": "PT Buku Usaha Digital (Buku Warung)",
        "project_code": "BUD01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-02-01",
        "end_date": "2026-04-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 42,
        "group": "NGA",
        "customer": "PT Indo Mai Go",
        "project_code": "IMG01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": null,
        "end_date": null,
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 43,
        "group": "NGA",
        "customer": "PT Wira Jasa Angkasa",
        "project_code": "WJA01HLP01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-04-15",
        "end_date": "2026-11-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 44,
        "group": "NGA",
        "customer": "PT Acmic Electronic",
        "project_code": "AEC01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-01-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 45,
        "group": "NGA",
        "customer": "PT Garuda Indonesia",
        "project_code": "GIA06CGK01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-04-22",
        "end_date": "2026-04-27",
        "project_status": "Tidak Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "not_uploaded",
            "RR": "not_uploaded",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 46,
        "group": "NGA",
        "customer": "PT Aneka Petroindo Raya",
        "project_code": "APR03ALLOTOTSOT",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-05-13",
        "end_date": "2026-06-13",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 47,
        "group": "GA",
        "customer": "PT Aero Globe Indonesia",
        "project_code": "AGI07TBT01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2025-11-30",
        "end_date": "2026-03-31",
        "project_status": "Tidak Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 48,
        "group": "GA",
        "customer": "PT GMF Aeroasia, Tbk.",
        "project_code": "GMF35CGK02BCLP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2025-05-01",
        "end_date": "2028-04-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 49,
        "group": "NGA",
        "customer": "PT Anugerah Bangun Bersama",
        "project_code": "ABB02JBA01BCLP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-02-01",
        "end_date": "2027-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 50,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI02CKR01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 51,
        "group": "NGA",
        "customer": "PT Krayon Konsultan Indo",
        "project_code": "CKI01JDB01BCAP1",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-05-01",
        "end_date": "2027-04-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 52,
        "group": "NGA",
        "customer": "PT Aerojasa Cargo",
        "project_code": "AJC02ALL01BCAP1",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-06-01",
        "end_date": "2027-05-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 53,
        "group": "NGA",
        "customer": "PT Aneka Petroindo Raya",
        "project_code": "APR03ALLOTOTSOT",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-06-01",
        "end_date": "2026-06-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 54,
        "group": "NGA",
        "customer": "PT Aneka Petroindo Raya",
        "project_code": "APR01ALL01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-07-01",
        "end_date": "2027-06-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 55,
        "group": "NGA",
        "customer": "PT Braja Mukti Cakra",
        "project_code": "BMC01BEK01BCLP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-02-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 56,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI03JSE01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "pending",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 57,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI05CKR01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 58,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI06CKR01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-04-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 59,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI01CKR01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-04-01",
        "end_date": "2027-03-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "not_uploaded",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 60,
        "group": "NGA",
        "customer": "PT Linfox Logistics Indonesia",
        "project_code": "LLI07CKR02BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-05-01",
        "end_date": "2027-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 61,
        "group": "NGA",
        "customer": "PT Pos Logistik Indonesia",
        "project_code": "PLI02TNG01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-06-01",
        "end_date": "2027-05-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 62,
        "group": "NGA",
        "customer": "PT Andalan Samudera Megatrans",
        "project_code": "ASM01PLM01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-07-25",
        "end_date": "2027-07-24",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 63,
        "group": "NGA",
        "customer": "PT Multi Terminal Indonesia",
        "project_code": "MTI03TNG01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-07-01",
        "end_date": "2027-05-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 64,
        "group": "NGA",
        "customer": "PT PLN Indonesia Power",
        "project_code": "PIP04JBA01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-07-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 65,
        "group": "GA",
        "customer": "PT Aerofood Indonesia",
        "project_code": "ACS04CGK01BCAP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 66,
        "group": "GA",
        "customer": "PT Aerofood Indonesia",
        "project_code": "ACS02CGK01BSEP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 67,
        "group": "GA",
        "customer": "PT Aerofood Indonesia",
        "project_code": "ACS05SUB01BSEP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "not_uploaded",
            "RR": "verified",
            "PA": "verified",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 68,
        "group": "NGA",
        "customer": "PT XL Smart Telecom Sejahtera",
        "project_code": "STE01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-08-01",
        "end_date": "2027-07-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 69,
        "group": "NGA",
        "customer": "PT Griff Prima Abadi",
        "project_code": "GFP01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-07-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "not_uploaded",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 70,
        "group": "NGA",
        "customer": "PT Kalista Biru Nusantara",
        "project_code": "KBI03MED01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-08-05",
        "end_date": "2027-08-04",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 71,
        "group": "NGA",
        "customer": "PT Kalista Soter Hastia",
        "project_code": "KSH01JTI01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-08-05",
        "end_date": "2027-08-04",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 72,
        "group": "NGA",
        "customer": "PT Kalista Soter Hastia",
        "project_code": "KSH02IKN01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-08-05",
        "end_date": "2027-08-04",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 73,
        "group": "NGA",
        "customer": "PT Kalista Soter Hastia",
        "project_code": "KSH05PKU01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-08-05",
        "end_date": "2027-08-04",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 74,
        "group": "NGA",
        "customer": "PT Bahtera Adi Jaya",
        "project_code": "BAJ01TNG01BCLP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-09-17",
        "end_date": "2026-09-19",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 75,
        "group": "NGA",
        "customer": "PT Cablenet Fiber Data",
        "project_code": "CFD01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-09-15",
        "end_date": "2027-09-14",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 76,
        "group": "GA",
        "customer": "PT Aerofood Indonesia",
        "project_code": "ACS09CGK01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-09-01",
        "end_date": "2027-07-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 77,
        "group": "NGA",
        "customer": "PT Float Oat Indonesia",
        "project_code": "FOI01ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-10-15",
        "end_date": "2026-11-06",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 78,
        "group": "NGA",
        "customer": "Baker Hughes Indonesia",
        "project_code": "BHI01BEK01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 79,
        "group": "NGA",
        "customer": "Baker Hughes Indonesia",
        "project_code": "BHI03PLM01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 80,
        "group": "NGA",
        "customer": "Baker Hughes Indonesia",
        "project_code": "BHI05CKD01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "verified"
        }
    },
    {
        "source_row": 81,
        "group": "NGA",
        "customer": "PT Dassault Aviation Indonesia",
        "project_code": "DAI01JSE01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-10-28",
        "end_date": "2027-04-27",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 82,
        "group": "NGA",
        "customer": "PT Bahtera Adi Jaya",
        "project_code": "BAJ02TNG01BCLP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-10-19",
        "end_date": "2026-10-25",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 83,
        "group": "NGA",
        "customer": "PT Ekspres Transportasi Antarbenua",
        "project_code": "ETA01HLP01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 84,
        "group": "NGA",
        "customer": "PT Wira Adirajasa Dirgantara",
        "project_code": "WAD01HLP01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-10-01",
        "end_date": "2027-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 85,
        "group": "NGA",
        "customer": "PT Wira Jasa Angkasa",
        "project_code": "WJA01HLP01BCAP1",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-04-15",
        "end_date": "2027-09-30",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 86,
        "group": "NGA",
        "customer": "PT Griff Prima Abadi",
        "project_code": "GFP03ALL01BCAP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-11-06",
        "end_date": "2026-11-08",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 87,
        "group": "GA",
        "customer": "PT GMF Aeroasia, Tbk.",
        "project_code": "GMF45CGK01BCAP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-11-01",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 88,
        "group": "NGA",
        "customer": "PT Kalista Soter Hastia",
        "project_code": "KSH06TGS01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-10-26",
        "end_date": "2026-11-25",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 89,
        "group": "NGA",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "project_code": "KKK01JSE01BCLP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-08-09",
        "end_date": "2027-08-08",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 90,
        "group": "NGA",
        "customer": "Koperasi Konsumen Karyawan Agrinas Jaladri Nusantara",
        "project_code": "KKK02JSE01BSEP2",
        "year": 2026,
        "ams": "Budi",
        "start_date": "2026-08-09",
        "end_date": "2027-08-08",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 92,
        "group": "GA",
        "customer": "PT Aerofood Indonesia",
        "project_code": "ACS06CGK01BCAP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-02-01",
        "end_date": "2028-01-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "verified",
            "PA": "verified",
            "PI": "verified",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 93,
        "group": "GA",
        "customer": "PT GMF Aeroasia, Tbk.",
        "project_code": "GMF12CGK01BSKP2",
        "year": 2026,
        "ams": "Faisal",
        "start_date": "2026-01-10",
        "end_date": "2027-01-04",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "not_uploaded",
            "GI": "not_uploaded",
            "RR": "not_uploaded",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 94,
        "group": "NGA",
        "customer": "PT Bakrie Autoparts",
        "project_code": "BAP01BEK01BCLP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-11-01",
        "end_date": "2027-10-27",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "pending",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 95,
        "group": "NGA",
        "customer": "PT Kalista Mobilitas Indonesia",
        "project_code": "KMI07DEP01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-10-23",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "pending",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    },
    {
        "source_row": 96,
        "group": "NGA",
        "customer": "PT Kalista Mobilitas Indonesia",
        "project_code": "KMI08DEP01BCAP2",
        "year": 2026,
        "ams": "Ais",
        "start_date": "2026-10-28",
        "end_date": "2026-12-31",
        "project_status": "Aktif",
        "documents": {
            "PROPOSAL": "verified",
            "GI": "verified",
            "RR": "pending",
            "PA": "not_uploaded",
            "PI": "not_uploaded",
            "KONTRAK": "verified",
            "BOQ": "not_uploaded"
        }
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);

        $documentCodes = ['PROPOSAL', 'GI', 'RR', 'PA', 'PI', 'KONTRAK', 'BOQ'];

        $documentTypes = DocumentType::query()
            ->whereIn('code', $documentCodes)
            ->get()
            ->keyBy('code');

        $missingTypes = array_diff($documentCodes, $documentTypes->keys()->all());

        if (! empty($missingTypes)) {
            throw new RuntimeException(
                'Document type belum tersedia: ' . implode(', ', $missingTypes)
            );
        }

        // Mapping AMS sesuai data users yang sudah dikonfirmasi.
        $amsUserIds = [
            'Faisal' => 3,
            'Budi' => 4,
            'Ais' => 6, // Ais adalah Rizka Nugraha Wahyudi.
        ];

        $amsUsers = [];
        foreach ($amsUserIds as $name => $id) {
            $amsUsers[$name] = User::query()->find($id);

            if (! $amsUsers[$name]) {
                throw new RuntimeException("User AMS {$name} dengan ID {$id} tidak ditemukan.");
            }
        }

        // Pastikan semua kode proyek terisi sebelum menghapus data lama.
        foreach ($rows as $row) {
            if (empty($row['project_code']) || empty($row['customer'])) {
                throw new RuntimeException(
                    'Project code/customer kosong pada baris Excel nomor ' . $row['source_row']
                );
            }
        }

        // Kelompokkan dan urutkan per project code agar nomor periode konsisten.
        usort($rows, function ($a, $b) {
            $codeComparison = strcmp($a['project_code'], $b['project_code']);

            if ($codeComparison !== 0) {
                return $codeComparison;
            }

            $dateA = $a['start_date'] ?? '9999-12-31';
            $dateB = $b['start_date'] ?? '9999-12-31';

            return strcmp($dateA, $dateB)
                ?: ($a['source_row'] <=> $b['source_row']);
        });

        DB::transaction(function () use ($rows, $documentTypes, $amsUsers) {
            /*
             * REPLACE TOTAL:
             * Menghapus seluruh master project lama.
             * project_periods dan project_period_documents ikut terhapus
             * melalui cascadeOnDelete() pada migration.
             *
             * Data users, roles, units, dan document_types tidak dihapus.
             */
            Project::query()->delete();

            $periodCounters = [];

            foreach ($rows as $row) {
                $projectCode = trim($row['project_code']);

                // Satu project code menjadi satu master project.
                $project = Project::query()->firstOrCreate(
                    ['project_code' => $projectCode],
                    [
                        'group_name' => $row['group'],
                        'customer_name' => $row['customer'],
                    ]
                );

                $periodCounters[$projectCode] = ($periodCounters[$projectCode] ?? 0) + 1;
                $periodNumber = $periodCounters[$projectCode];

                $amsName = trim($row['ams']);
                $amsUserId = $amsName !== ''
                    ? ($amsUsers[$amsName]->id ?? null)
                    : null;

                $periodStatus = mb_strtolower(trim($row['project_status'])) === 'tidak aktif'
                    ? 'inactive'
                    : 'active';

                // Event created pada ProjectPeriod otomatis membuat checklist.
                $period = ProjectPeriod::query()->create([
                    'project_id' => $project->id,
                    'period_number' => $periodNumber,
                    'year_entered' => $row['year'],
                    'ams_user_id' => $amsUserId,
                    'start_date' => $row['start_date'],
                    'end_date' => $row['end_date'],
                    'status' => $periodStatus,
                ]);

                foreach ($row['documents'] as $documentCode => $status) {
                    $documentType = $documentTypes->get($documentCode);

                    // Tidak menggunakan current_evidence_id karena kolom
                    // tersebut tidak ada pada migration yang diberikan.
                    $period->documents()->updateOrCreate(
                        ['document_type_id' => $documentType->id],
                        ['status' => $status]
                    );
                }
            }
        });

        $this->command?->info(
            'Import selesai: ' . count($rows) . ' baris Excel diproses; '
            . count(array_unique(array_column($rows, 'project_code')))
            . ' master project dibuat.'
        );
    }
}
