<style>
.admin-page-new {
    max-width: 1320px;
    margin: 42px auto 85px;
    padding: 0 24px;
    color: #39352f;
}

/* HERO */
.admin-hero {
    position: relative;
    overflow: hidden;
    padding: 62px 58px;
    margin-bottom: 30px;
    color: #f8f5ef;
    background: #38362f;
    border-radius: 26px;
    box-shadow: 0 18px 40px rgba(48, 43, 35, .12);
}

.admin-hero::after {
    content: "";
    position: absolute;
    width: 330px;
    height: 330px;
    right: -75px;
    top: -145px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
    box-shadow:
        0 0 0 35px rgba(255,255,255,.035),
        0 0 0 75px rgba(255,255,255,.025);
}

.admin-hero .eyebrow {
    position: relative;
    z-index: 1;
    color: #c7b69e;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 4px;
}

.admin-hero h1 {
    position: relative;
    z-index: 1;
    max-width: 650px;
    margin: 20px 0 14px;
    color: #fffaf2;
    font-family: Georgia, serif;
    font-size: clamp(38px, 5vw, 58px);
    font-weight: 400;
    line-height: 1.12;
}

.admin-hero p {
    position: relative;
    z-index: 1;
    max-width: 550px;
    margin: 0;
    color: #c9c2b6;
    font-size: 14px;
    line-height: 1.9;
}

/* TRANSPARANSI */
.admin-transparency {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 25px;
    padding: 32px 36px;
    margin-bottom: 48px;
    background: #eae3d7;
    border: 1px solid #dfd5c7;
    border-radius: 22px;
}

.admin-transparency::before {
    content: "LAPORAN KEUANGAN";
    display: block;
    position: absolute;
    top: -10px;
    left: 30px;
    padding: 4px 12px;
    color: #82735f;
    background: #f8f6f1;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
}

.admin-transparency-info {
    flex: 1;
    min-width: 230px;
}

.admin-transparency h2 {
    margin: 0 0 10px;
    color: #39342d;
    font-family: Georgia, serif;
    font-size: 30px;
    font-weight: 400;
}

.admin-transparency p {
    max-width: 580px;
    margin: 0;
    color: #766e62;
    font-size: 13px;
    line-height: 1.8;
}

.admin-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.admin-actions a {
    display: inline-block;
    padding: 13px 19px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    transition: .25s ease;
}

.admin-actions a:hover {
    transform: translateY(-3px);
}

.admin-action-dark {
    color: #fff !important;
    background: #39352f;
}

.admin-action-light {
    color: #51483d !important;
    background: #faf8f3;
    border: 1px solid #d8cebf;
}

/* PANEL */
.admin-panel {
    position: relative;
    padding: 34px;
    margin-bottom: 30px;
    background: #fffefa;
    border: 1px solid #e9e2d7;
    border-radius: 22px;
    box-shadow: 0 9px 28px rgba(57, 48, 35, .045);
    transition: box-shadow .25s ease, transform .25s ease;
}

.admin-panel:hover {
    box-shadow: 0 15px 35px rgba(57, 48, 35, .075);
}

.admin-panel-heading {
    position: relative;
    padding-bottom: 20px;
    margin-bottom: 25px;
    border-bottom: 1px solid #eee9e0;
}

.admin-panel-heading::before {
    content: "";
    display: block;
    width: 34px;
    height: 3px;
    margin-bottom: 15px;
    background: #a18b6e;
    border-radius: 5px;
}

.admin-panel-heading h2 {
    margin: 0 0 9px;
    color: #39342d;
    font-family: Georgia, serif;
    font-size: 29px;
    font-weight: 400;
}

.admin-panel-heading p {
    margin: 0;
    color: #8b8275;
    font-size: 13px;
    line-height: 1.8;
}

/* FORM */
.admin-form-grid-new {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.admin-form-grid-new label {
    display: flex;
    flex-direction: column;
    gap: 10px;
    color: #5f574c;
    font-size: 12px;
    font-weight: 700;
}

.admin-form-grid-new input,
.admin-form-grid-new textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 15px 16px;
    color: #39352f;
    background: #f8f6f1;
    border: 1px solid #e7dfd3;
    border-radius: 12px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 400;
    transition: .2s ease;
}

.admin-form-grid-new input:hover,
.admin-form-grid-new textarea:hover {
    border-color: #c9b9a3;
}

.admin-form-grid-new input:focus,
.admin-form-grid-new textarea:focus,
.admin-page-new select:focus {
    outline: none;
    background: #fff;
    border-color: #9b8568;
    box-shadow: 0 0 0 4px rgba(155,133,104,.12);
}

.admin-form-grid-new textarea {
    resize: vertical;
    min-height: 100px;
}

.admin-form-wide-new {
    grid-column: 1 / -1;
}

.admin-save-button {
    padding: 14px 25px;
    color: white;
    background: #39352f;
    border: 0;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s ease;
}

.admin-save-button:hover {
    background: #88765f;
    transform: translateY(-2px);
}

/* TABLE */
.admin-table-scroll {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #eee9e0;
    border-radius: 14px;
}

.admin-table-new {
    width: 100%;
    min-width: 720px;
    border-collapse: separate;
    border-spacing: 0;
}

.admin-table-new th {
    padding: 17px 15px;
    color: #827664;
    background: #f3efe8;
    border-bottom: 1px solid #e7dfd3;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    white-space: nowrap;
}

.admin-table-new td {
    padding: 18px 15px;
    color: #514b42;
    background: #fffefa;
    border-bottom: 1px solid #f0ece5;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
}

.admin-table-new tbody tr {
    transition: background .2s ease;
}

.admin-table-new tbody tr:hover td {
    background: #faf7f1;
}

.admin-table-new tr:last-child td {
    border-bottom: 0;
}

/* STATUS */
.admin-status {
    display: inline-block;
    padding: 7px 13px;
    color: #6d604d;
    background: #eee8dc;
    border: 1px solid #e5dac9;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-disaster-action {
    padding: 10px 15px;
    color: #fff;
    background: #39352f;
    border: 0;
    border-radius: 25px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
}

.admin-disaster-action:hover,
.admin-status-form button:hover {
    background: #89765f;
    transform: translateY(-1px);
}

.admin-disaster-action.archive {
    color: #805e45;
    background: #f1e7dc;
}

.admin-disaster-action.restore {
    color: #52674f;
    background: #e8eee4;
}

/* STATUS FORM */
.admin-status-form {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 250px;
}

.admin-page-new select {
    padding: 11px 13px;
    color: #514b42;
    background: #f8f6f1;
    border: 1px solid #e5ded2;
    border-radius: 10px;
    font-family: inherit;
    font-size: 11px;
}

.admin-status-form button {
    padding: 11px 16px;
    color: white;
    background: #39352f;
    border: 0;
    border-radius: 25px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
    white-space: nowrap;
}

/* LINKS */
.admin-page-new .proof-link,
.admin-page-new a:not(.admin-actions a) {
    color: #806b50;
    font-weight: 600;
    text-underline-offset: 4px;
}

.admin-page-new .proof-link:hover {
    color: #39352f;
}

/* EMPTY & PAGINATION */
.admin-empty {
    padding: 35px !important;
    color: #999083 !important;
    text-align: center;
}

.admin-page-new .pagination {
    margin-top: 22px;
}

/* RESPONSIVE */
@media (max-width: 760px) {
    .admin-page-new {
        margin-top: 25px;
        padding: 0 14px;
    }

    .admin-hero {
        padding: 42px 27px;
        border-radius: 20px;
    }

    .admin-hero h1 {
        font-size: 38px;
    }

    .admin-transparency {
        padding: 28px 23px;
    }

    .admin-actions {
        width: 100%;
    }

    .admin-panel {
        padding: 23px 17px;
        border-radius: 17px;
    }

    .admin-panel-heading h2 {
        font-size: 25px;
    }

    .admin-form-grid-new {
        grid-template-columns: 1fr;
    }

    .admin-form-wide-new {
        grid-column: auto;
    }

    .admin-status-form {
        min-width: 240px;
    }
}
</style>
