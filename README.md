# Codezinr Clinic website

Laravel 12, SQLite, plain CSS (no npm build needed). All content is dummy data.

## Run

    php artisan serve        # http://127.0.0.1:8000
    php artisan test
    php artisan clinic:inbox # visit requests and complaints sent through the site

On a new machine first run `composer install`, copy `.env.example` to `.env`, then `php artisan key:generate` and `php artisan migrate`.

## Change the content

Clinic details, doctors, rates, rights and translations are in `config/clinic.php`. Colours are at the top of `public/css/site.css`.

## Compliance map

Source: Maharashtra Clinical Establishments (Registration and Regulation) Bill, 2026 (L.A. Bill LI of 2026), as amended in the Joint Committee report:
https://prsindia.org/files/bills_acts/bills_states/maharashtra/2026/Joint_Committee_Report.pdf

| Section | Requirement | Page | Must be on the website? |
|---|---|---|---|
| 11(1)(b) | Rates in Marathi, Hindi, English | `/rates` | **Yes**, and on the premises |
| 11(1)(a) | Registration certificate | `/registration` | Premises only |
| 11(1)(c) | Doctors' names, qualifications, registration numbers | `/doctors` | Premises only (NMC guidelines ask for it in online posts) |
| 11(2) | Itemised bill, written estimate and consent for extras | `/estimates-and-billing` | Practice, not a web page |
| 13 | Charter of patients' rights, three languages | `/patient-rights` | Premises only |
| 13(1)(b), (h) | Records and discharge card | `/medical-records` | Practice |
| 13(1)(i) | Complaint register | `/complaints` | Kept at the clinic |
| 10(2), (3) | Emergency care | `/emergency-care` | Practice |

Status on 26 December 2026: reported passed by both Houses (16 and 17 December). No report of the Governor's assent, a commencement date or rules was found. The rules will set the forms for the rate list and bill.

The National Medical Commission's advertising guidelines are why the site has no testimonials, before/after photos, "best doctor" claims, discounts or doctor photographs. Keep it that way.

## Before going live

- Replace every value in `config/clinic.php`, then set `CLINIC_DEMO=false`.
- Have a native speaker check the Marathi and Hindi, and a lawyer check the legal pages.
- Confirm the clinic can keep the promises made on the site: 72 hours for records, complaint reply times, data deletion.
- Set `APP_ENV=production`, `APP_DEBUG=false`, use HTTPS, and keep `APP_KEY` safe: complaints are encrypted with it.
- Add a staff login or notifications for visit requests and complaints.
