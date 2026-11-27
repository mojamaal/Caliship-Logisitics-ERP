<div align="center">

# 🚢 Caliship — Freight Forwarding ERP

**One shipment. One job file. Every department.**

A full-stack ERP that runs a freight forwarding business end to end — from the first customer inquiry to the final invoice and job profitability — across sea, air and land, import and export.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-73%20tables-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?logo=javascript&logoColor=black)
![Dependencies](https://img.shields.io/badge/Framework-none-0F5C8C)
![Roles](https://img.shields.io/badge/RBAC-11%20roles-2EC4B6)

**Designed and built by [Mohammed Jamaal Rushdi](https://github.com/mojamaal) · AI Full Stack Engineer**

<img src="screenshots/02-dashboard.png" alt="Management dashboard" width="900">

</div>

---

## 📌 At a glance

| | |
|---|---|
| **Domain** | International freight forwarding & logistics (Sri Lanka configuration, multi-currency) |
| **Scope** | CRM · Rates · Quotations · Shipments · Consolidations · Documents · Customs · Fleet · Warehouse · Finance · Reports · Customer Portal |
| **Data model** | 73 relational tables with the shipment job at the centre |
| **Users** | 10 staff roles plus a separate customer portal, with branch-level data scoping |
| **Stack** | PHP 8, MySQL/MariaDB, vanilla JavaScript, hand-rolled design system — no application framework, no build step |

## 🎯 The problem

Freight forwarders juggle rate sheets in e-mail, bookings in spreadsheets, documents retyped by hand and profit calculated weeks after the cargo has gone. Details get re-entered at every desk, and mistakes in a consignee name or a missed surcharge cost real money.

## 💡 The solution

Everything hangs off **one central job record**. Information is captured once and flows to every department.

```mermaid
flowchart LR
    A[Inquiry / Lead] --> B[Rates & Quotation]
    B --> C((Shipment Job))
    C --> D[Operations<br/>Sea · Air · Land]
    C --> E[Documents<br/>B/L · AWB]
    C --> F[Customs]
    C --> G[Transport &<br/>Warehouse]
    C --> H[Tracking &<br/>Milestones]
    D & E & F & G & H --> I[Cost Sheet]
    I --> J[Invoices · Supplier Bills]
    J --> K[General Ledger]
    K --> L[Dashboard & Reports]
```

---

## 🖼️ Product tour

### The job file — the heart of the system
Route, schedule, parties and a live milestone tracker, with a guided **"next step"** banner and missing-document alerts.

<img src="screenshots/03-job-overview.png" alt="Shipment job overview" width="900">

### Real-time job profitability
Estimated vs. billed costs, projected and actual margin, and customs duty paid on the customer's behalf correctly kept out of revenue.

<img src="screenshots/04-job-profit.png" alt="Job cost sheet and profit" width="900">

### Rate-driven quotation builder
Pick a lane, apply a carrier rate with its surcharges and the customer's agreed pricing, and watch the margin update as you type. An accepted quote converts into a booking without retyping.

<img src="screenshots/10-quote-builder.png" alt="Quotation builder" width="900">

### Tracking board & milestones
<table>
<tr>
<td width="50%"><img src="screenshots/07-tracking-board.png" alt="Tracking board"></td>
<td width="50%"><img src="screenshots/05-job-milestones.png" alt="Milestone workflow"></td>
</tr>
</table>

### Sales pipeline & customer 360°
<table>
<tr>
<td width="50%"><img src="screenshots/08-lead-pipeline.png" alt="Lead pipeline"></td>
<td width="50%"><img src="screenshots/17-customer-360.png" alt="Customer 360 view"></td>
</tr>
</table>

### LCL consolidation & container cost control
Many customers, one container: master vs. house shipments, cost allocation by volume or weight, and demurrage / detention free-time clocks.

<table>
<tr>
<td width="50%"><img src="screenshots/11-consolidation.png" alt="Consolidation"></td>
<td width="50%"><img src="screenshots/12-demurrage.png" alt="Demurrage and detention"></td>
</tr>
</table>

### Documents & customs clearance
Shipping documents generated from the job, versioned and approved; a clearance workflow with checklist, declaration, duty and release.

<table>
<tr>
<td width="50%"><img src="screenshots/14-bill-of-lading.png" alt="House Bill of Lading"></td>
<td width="50%"><img src="screenshots/13-customs.png" alt="Customs clearance"></td>
</tr>
</table>

### Finance & management reporting
<table>
<tr>
<td width="50%"><img src="screenshots/15-statements.png" alt="Financial statements"></td>
<td width="50%"><img src="screenshots/16-profitability.png" alt="Profitability report"></td>
</tr>
</table>

### Customer self-service portal — desktop and mobile
Customers track cargo, download documents, check balances and request quotes. They never see buying rates or margins.

<table>
<tr>
<td width="40%"><img src="screenshots/19-portal-home.png" alt="Portal home"></td>
<td width="40%"><img src="screenshots/20-portal-tracking.png" alt="Portal tracking"></td>
<td width="20%"><img src="screenshots/21-portal-mobile.png" alt="Portal on mobile"></td>
</tr>
</table>

<details>
<summary><b>More screens</b> — sign-in, shipment list, rate library, warehouse, mobile dashboard</summary>
<br>
<table>
<tr><td width="50%"><img src="screenshots/01-login.png" alt="Sign in"></td><td width="50%"><img src="screenshots/06-shipments.png" alt="Shipments"></td></tr>
<tr><td><img src="screenshots/09-rates.png" alt="Rate library"></td><td><img src="screenshots/18-warehouse.png" alt="Cargo in storage"></td></tr>
</table>
<img src="screenshots/22-dashboard-mobile.png" alt="Dashboard on mobile" width="300">
</details>

---

## 🧩 Modules

| Area | Highlights |
|---|---|
| **CRM** | Lead pipeline, follow-ups, customer history, credit limits, customer-specific pricing |
| **Rates & tariffs** | Buying vs. selling rates, surcharges, validity, air weight breaks, chargeable-weight calculator |
| **Quotations** | Live margin, revisions, manager approval below target margin, expiry, one-click booking |
| **Shipments** | FCL, LCL, air and road; separate configurable import and export workflows; dangerous-goods approval gate |
| **Consolidation & containers** | Master / house records, cost allocation, deconsolidation, demurrage and detention |
| **Documents** | HBL, HAWB, packing list, commercial invoice, arrival notice, delivery order and more |
| **Customs** | Document checklist, declaration tracking, queries, duty and disbursements, release |
| **Transport & fleet** | Trips, drivers, vehicle expiries, fuel and maintenance, proof of delivery |
| **Warehouse / CFS** | Customer-owned cargo, locations, movements, damage records, storage fees |
| **Partners & risk** | Carriers and overseas agents, debit / credit notes, cargo insurance, claims |
| **Finance** | Invoicing, receipts, supplier bills with expected-vs-billed control, double-entry ledger, bank reconciliation, fixed assets, tax, P&L, balance sheet, cash flow |
| **Management** | Dashboard, filterable reports with CSV export, tasks, approvals, alerts, audit log, branches |

---

## ⚙️ Engineering highlights

- **Domain-driven core** — business rules live in focused engines (`freight`, `billing`, `accounting`, `docs`), keeping screens thin.
- **Accounting that balances** — every invoice, receipt, bill and payment posts a balanced double-entry journal, including realised foreign-exchange gain and loss.
- **Transactional integrity** — multi-step operations (quote → booking, invoicing, payments, bill approval) run inside database transactions.
- **Concurrency-safe numbering** — job, quote and invoice numbers are issued atomically, so two users never receive the same reference.
- **Configurable workflows** — milestones, required documents and approval rules are data, editable without touching code.
- **Full auditability** — sensitive changes record who, when, the previous value, the new value and the reason.
- **Reusable UI system** — a declarative CRUD engine powers the master-data screens; a shared design system keeps every screen consistent and responsive.

### 🔐 Security

PDO prepared statements · CSRF protection on forms · output escaping · bcrypt password hashing · login throttling · hardened session cookies · role-based permissions on every page · branch and customer data isolation · uploads validated by type and size and served only through an access-checked endpoint.

### 🏗️ Architecture

```mermaid
flowchart TB
    subgraph UI[Presentation]
        S[Staff workspace]
        P[Customer portal]
    end
    subgraph Core[Domain engines]
        F[freight.php<br/>rates · quotes · jobs · workflow]
        B[billing.php<br/>AR · AP · FX]
        A[accounting.php<br/>general ledger]
        D[docs.php<br/>generation · versions]
    end
    subgraph Platform
        R[Auth · RBAC · Audit · CSRF]
        DB[(MySQL / MariaDB)]
    end
    S --> Core
    P --> Core
    Core --> R --> DB
```

```
includes/   domain engines, auth, UI helpers, CRUD engine
crm/ pricing/ sales/        leads, customers, rates, quotations
ops/ docs/ customs/         jobs, consolidations, containers, documents, clearance
transport/ warehouse/       fleet, trips, cargo storage
partners/ claims/           carriers, agents, insurance, claims
finance/ reports/ master/   accounting, analytics, configuration
portal/                     customer self-service
database/                   schema, installer, demo data
```

---

## 🚀 Run it locally

**Requirements:** XAMPP (or Apache + PHP 8.1+ + MariaDB / MySQL).

```bash
# 1. Clone into your web root as "caliship"
git clone https://github.com/mojamaal/Caliship-Logisitics-ERP.git caliship

# 2. Create the database with schema and demo data (creates a dedicated `caliship` database)
cd caliship
php database/install.php --force

# 3. Open the app
#    http://localhost/caliship/
```

Database and URL settings are in `config/config.php`. Use `--no-demo` for an empty installation.

<details>
<summary><b>Demo accounts</b> (local demo data only)</summary>

| User | Password | Role |
|---|---|---|
| `admin` | `admin123` | Owner / Director |
| `nimal` | `demo123` | Sales Manager |
| `kasun` | `demo123` | Sales Executive |
| `ruwan` | `demo123` | Operations Manager |
| `sanduni` | `demo123` | Operations Executive |
| `nadeesha` | `demo123` | Documentation |
| `pradeep` | `demo123` | Customs |
| `mahesh` | `demo123` | Transport |
| `ishara` | `demo123` | Warehouse |
| `ayesha` | `demo123` | Accounts |
| `abcfurniture` | `demo123` | Customer portal |

All companies, people and figures in the demo data are fictional.
</details>

## 🗺️ Roadmap

- Carrier and airline tracking API integrations
- Authorised customs filing integration
- Server-side PDF rendering and SMTP delivery queue
- Automatic data capture from uploaded shipping documents and delay-risk alerts
- Automated test suite and CI pipeline

*Today, PDFs are produced with the browser's Print / Save as PDF, e-mails are logged (sent when a mail server is enabled), and tracking and customs status are updated by staff.*

---

## 👨‍💻 About me

I'm **Mohammed Jamaal Rushdi**, an **AI Full Stack Engineer** who builds software around how a business really works.

Caliship shows how I approach a complex domain: start from the workflow, model it properly, then make it simple for the person at the desk. It covers product thinking, database design, backend business logic, financial accuracy, security and interface design in one system.

**What I bring to a team**

- 🧠 Translating messy real-world processes into clean data models
- 🧱 End-to-end delivery: database → business logic → UI → documentation
- 💰 Care for correctness where money and compliance are involved
- 🎨 Interfaces that non-technical users can pick up quickly

📫 **Open to opportunities** — connect with me on [GitHub](https://github.com/mojamaal).

---

## 📄 License

Copyright © 2026 Mohammed Jamaal Rushdi. **All Rights Reserved.** Published for portfolio viewing only — see [LICENSE](LICENSE).
