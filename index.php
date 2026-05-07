<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Application Form</title>
  <style>
    :root {
      --page-bg: #ffffff;
      --panel: #ffffff;
      --ink: #172432;
      --muted: #607284;
      --line: #d6e0e8;
      --soft-line: #eef3f7;
      --brand: #244a72;
      --brand-dark: #132d48;
      --accent: #118477;
      --accent-soft: #effaf8;
      --warm: #c46a3d;
      --warm-soft: #fff6ef;
      --sky: #eaf4ff;
      --field-bg: #fcfdff;
      --shadow: 0 20px 56px rgba(19, 45, 72, 0.12);
      --shadow-soft: 0 9px 24px rgba(19, 45, 72, 0.08);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      color: var(--ink);
      background: var(--page-bg);
      padding: 32px 18px;
      animation: pageFade 0.55s ease both;
    }

    .application-form {
      width: min(1020px, 100%);
      margin: 0 auto;
      background: var(--panel);
      border: 1px solid rgba(215, 224, 231, 0.95);
      border-radius: 8px;
      padding: 0;
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: formRise 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
    }

    .application-form::before {
      content: "";
      display: block;
      height: 6px;
      background: linear-gradient(90deg, var(--brand), var(--accent), var(--warm));
    }

    .form-header {
      display: grid;
      grid-template-columns: 1fr 150px;
      gap: 28px;
      align-items: start;
      padding: 30px;
      border-bottom: 1px solid var(--line);
      background:
        linear-gradient(135deg, rgba(36, 74, 114, 0.08), rgba(17, 132, 119, 0.08), rgba(196, 106, 61, 0.06)),
        linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    }

    .form-header > * {
      animation: softSlide 0.55s ease both;
    }

    .form-header > *:nth-child(2) {
      animation-delay: 0.12s;
    }

    .company-brand {
      display: grid;
      grid-template-columns: 68px 1fr;
      gap: 14px;
      align-items: center;
      margin-bottom: 18px;
    }

    .company-logo {
      width: 68px;
      height: 68px;
      border-radius: 8px;
      object-fit: contain;
      background: transparent;
      border: 0;
      box-shadow: none;
      padding: 0;
    }

    .company-name {
      margin: 0;
      font-size: 28px;
      line-height: 1.15;
      color: var(--brand-dark);
      text-transform: uppercase;
      letter-spacing: 0;
    }

    h1 {
      margin: 0 0 10px;
      font-size: 24px;
      line-height: 1.2;
      text-transform: uppercase;
      letter-spacing: 0;
      color: var(--brand-dark);
    }

    .subtitle {
      margin: 0;
      font-size: 14px;
      line-height: 1.5;
      color: var(--muted);
      max-width: 620px;
    }

    .quick-nav {
      position: sticky;
      top: 0;
      z-index: 4;
      display: flex;
      gap: 8px;
      padding: 12px 30px;
      background: rgba(255, 255, 255, 0.92);
      border-bottom: 1px solid var(--soft-line);
      box-shadow: 0 8px 18px rgba(19, 45, 72, 0.06);
      backdrop-filter: blur(10px);
      overflow-x: auto;
    }

    .quick-nav a {
      flex: 0 0 auto;
      border: 1px solid var(--line);
      border-radius: 999px;
      padding: 8px 12px;
      color: var(--brand-dark);
      background: #ffffff;
      text-decoration: none;
      font-size: 12px;
      font-weight: 700;
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .quick-nav a:hover,
    .quick-nav a.is-active {
      color: #ffffff;
      border-color: transparent;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      box-shadow: 0 8px 18px rgba(17, 132, 119, 0.16);
      transform: translateY(-1px);
    }

    .subtitle::before {
      content: "";
      display: block;
      width: 58px;
      height: 3px;
      margin-bottom: 12px;
      border-radius: 999px;
      background: linear-gradient(90deg, var(--accent), var(--warm));
    }

    .photo-box {
      width: 150px;
      height: 178px;
      border: 2px dashed var(--brand);
      border-radius: 6px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 13px;
      font-weight: 700;
      line-height: 1.35;
      color: var(--muted);
      padding: 12px;
      background:
        linear-gradient(180deg, #ffffff, #fbfdff);
      cursor: pointer;
      overflow: hidden;
      transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .photo-box:hover {
      border-color: var(--accent);
      background: var(--accent-soft);
      box-shadow: 0 12px 26px rgba(22, 129, 118, 0.12);
      transform: translateY(-2px);
    }

    .photo-box img {
      display: none;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .photo-box.has-photo {
      padding: 0;
      border-style: solid;
      animation: popIn 0.28s ease both;
    }

    .photo-box.has-photo .photo-placeholder,
    .photo-box.has-photo .selected-file {
      display: none;
    }

    .photo-box.has-photo img {
      display: block;
    }

    .photo-upload-control {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 8px;
    }

    .photo-upload-btn {
      width: 150px;
      border: 0;
      border-radius: 4px;
      padding: 9px 10px;
      color: #ffffff;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .photo-upload-btn:hover,
    .submit-btn:hover {
      background: linear-gradient(135deg, var(--brand-dark), #0d7067);
    }

    .section {
      padding: 26px 30px 0;
      opacity: 0;
      transform: translateY(18px);
      transition: opacity 0.5s ease, transform 0.5s ease;
      scroll-margin-top: 76px;
    }

    .section.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .section-title {
      width: 100%;
      margin: 0 0 18px;
      padding: 11px 14px;
      font-size: 15px;
      color: #ffffff;
      background: linear-gradient(135deg, var(--brand-dark), var(--brand) 48%, var(--accent));
      border-bottom: 0;
      border-radius: 6px;
      text-transform: uppercase;
      letter-spacing: 0;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 18px rgba(31, 61, 88, 0.12);
    }

    .section-title::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 100%;
      height: 3px;
      background: rgba(255, 255, 255, 0.32);
      transform: translateX(-100%);
      transition: transform 0.45s ease;
    }

    .section.is-visible .section-title::after {
      transform: translateX(0);
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px 24px;
    }

    .grid.three {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 7px;
      min-width: 0;
    }

    label {
      font-size: 13px;
      font-weight: 700;
      color: #2d3b4a;
    }

    input,
    select,
    textarea {
      width: 100%;
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 4px;
      padding: 10px 12px;
      font: inherit;
      color: var(--ink);
      background: var(--field-bg);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.86);
      transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, transform 0.2s ease;
    }

    input:focus,
    select:focus,
    textarea:focus {
      outline: none;
      border-color: var(--accent);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(15, 138, 125, 0.14), var(--shadow-soft);
      transform: translateY(-1px);
    }

    select:disabled {
      color: #8b99a8;
      background: #f1f5f8;
      cursor: not-allowed;
    }

    .upload-field {
      gap: 0;
    }

    .file-input {
      position: absolute;
      width: 1px;
      height: 1px;
      opacity: 0;
      pointer-events: none;
    }

    .upload-box {
      min-height: 126px;
      border: 1px dashed #9eb1c0;
      border-radius: 8px;
      padding: 16px;
      background:
        linear-gradient(135deg, #ffffff, #fbfdff 58%, var(--accent-soft));
      box-shadow: 0 7px 18px rgba(31, 61, 88, 0.055);
      cursor: pointer;
      display: grid;
      grid-template-columns: 42px 1fr;
      gap: 10px 12px;
      align-items: center;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease, background 0.2s ease;
    }

    .upload-box:hover,
    .upload-field.has-file .upload-box {
      border-color: var(--accent);
      background:
        linear-gradient(135deg, #ffffff, #fbfffe 54%, #edf9f7);
      box-shadow: 0 12px 28px rgba(22, 129, 118, 0.1);
      transform: translateY(-2px);
    }

    .upload-icon {
      width: 42px;
      height: 42px;
      border-radius: 8px;
      display: grid;
      place-items: center;
      color: #ffffff;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      box-shadow: 0 8px 16px rgba(40, 80, 116, 0.2);
      font-size: 18px;
      line-height: 1;
    }

    .upload-copy {
      min-width: 0;
    }

    .upload-title {
      display: block;
      font-size: 14px;
      font-weight: 700;
      color: var(--brand-dark);
      margin-bottom: 4px;
    }

    .upload-hint {
      display: block;
      font-size: 12px;
      font-weight: 400;
      color: var(--muted);
      line-height: 1.35;
    }

    .upload-box .selected-file {
      grid-column: 1 / -1;
      min-height: 0;
      margin-top: 4px;
      padding: 8px 10px;
      border-radius: 6px;
      background: rgba(255, 255, 255, 0.68);
      border: 1px solid rgba(200, 211, 220, 0.7);
    }

    textarea {
      min-height: 92px;
      resize: vertical;
    }

    .full {
      grid-column: 1 / -1;
    }

    .upload-note {
      margin: 0 0 14px;
      font-size: 13px;
      color: var(--muted);
    }

    .selected-file {
      min-height: 18px;
      font-size: 12px;
      line-height: 1.35;
      color: var(--accent);
      overflow-wrap: anywhere;
      transition: color 0.2s ease, transform 0.2s ease;
    }

    .selected-file.has-file {
      color: #0d635d;
      animation: softPulse 0.4s ease both;
    }

    .section p {
      margin: 0;
      line-height: 1.55;
      color: #344456;
    }

    .signature-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-top: 32px;
    }

    .signature-line {
      border-top: 1px solid var(--brand);
      padding-top: 8px;
      font-weight: 700;
      font-size: 13px;
      color: #2d3b4a;
    }

    .actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 28px;
      padding: 24px 30px 30px;
      background: #fbfdff;
      border-top: 1px solid var(--soft-line);
    }

    button {
      border: 0;
      border-radius: 4px;
      min-height: 44px;
      padding: 11px 18px;
      font-weight: 700;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    button:hover {
      box-shadow: 0 10px 22px rgba(33, 66, 95, 0.16);
      transform: translateY(-1px);
    }

    button:active {
      transform: translateY(0);
    }

    .submit-btn {
      color: #ffffff;
      background: linear-gradient(135deg, var(--brand), var(--accent));
    }

    .print-btn {
      color: var(--brand-dark);
      background: linear-gradient(135deg, #e5edf4, #d9e7e5);
    }

    .print-btn:hover {
      background: #ccd9e4;
    }

    @keyframes pageFade {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    @keyframes formRise {
      from {
        opacity: 0;
        transform: translateY(16px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes softSlide {
      from {
        opacity: 0;
        transform: translateY(12px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes popIn {
      0% {
        transform: scale(0.98);
      }
      70% {
        transform: scale(1.02);
      }
      100% {
        transform: scale(1);
      }
    }

    @keyframes softPulse {
      0% {
        transform: translateY(3px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @media (max-width: 720px) {
      body {
        padding: 12px;
      }

      .application-form {
        border-radius: 6px;
      }

      .form-header,
      .grid,
      .grid.three,
      .signature-row {
        grid-template-columns: 1fr;
      }

      .form-header,
      .quick-nav,
      .section,
      .actions {
        padding-left: 18px;
        padding-right: 18px;
      }

      h1 {
        font-size: 24px;
      }

      .section-title {
        width: 100%;
      }

      .quick-nav {
        top: 0;
      }

      .photo-upload-control {
        align-items: flex-start;
      }

      .photo-box {
        justify-self: start;
      }

      .company-brand {
        grid-template-columns: 54px 1fr;
      }

      .company-logo {
        width: 54px;
        height: 54px;
      }

      .company-name {
        font-size: 22px;
      }

      .actions {
        flex-direction: column;
      }
    }

    @media print {
      body {
        background: #ffffff;
        padding: 0;
      }

      .application-form {
        width: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: none;
      }

      .actions {
        display: none;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }

      *,
      *::before,
      *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: 0.01ms !important;
      }

      .section {
        opacity: 1;
        transform: none;
      }
    }
  </style>
</head>
<body>
  <form class="application-form" action="submit.php" method="post" enctype="multipart/form-data">
    <header class="form-header">
      <div>
        <div class="company-brand">
          <img class="company-logo" src="assets/appzn-logo-transparent.png" alt="Appzon Technologies logo">
          <div>
            <p class="company-name">Appzon Technologies</p>
          </div>
        </div>
        <h1>Job Application Form</h1>
        <p class="subtitle">Please complete all details clearly and attach a recent passport size photograph.</p>
      </div>
      <div class="photo-upload-control">
        <label class="photo-box" for="photo_upload">
          <span class="photo-placeholder">Photo<br>Click to Upload</span>
          <img id="photo_preview" src="" alt="Applicant photo preview">
          <span id="photo_file_name" class="selected-file"></span>
        </label>
        <input id="photo_upload" type="file" name="photo" accept="image/*" hidden data-file-label="photo_file_name">
        <button class="photo-upload-btn" type="button" onclick="document.getElementById('photo_upload').click()">Upload Photo</button>
      </div>
    </header>

    <nav class="quick-nav" aria-label="Application sections">
      <a href="#position-details">Position</a>
      <a href="#personal-details">Personal</a>
      <a href="#contact-details">Contact</a>
      <a href="#education-details">Education</a>
      <a href="#documents-submitted">Documents</a>
      <a href="#declaration">Declaration</a>
    </nav>

    <section class="section" id="position-details">
      <h2 class="section-title">Position Details</h2>
      <div class="grid">
        <div class="field upload-field">
          <label for="position">Position Applied For</label>
          <input id="position" name="position" type="text" required>
        </div>
        <div class="field upload-field">
          <label for="department">Department</label>
          <input id="department" name="department" type="text">
        </div>
      </div>
    </section>

    <section class="section" id="personal-details">
      <h2 class="section-title">Personal Details</h2>
      <div class="grid">
        <div class="field">
          <label for="full_name">Full Name</label>
          <input id="full_name" name="full_name" type="text" required>
        </div>
        <div class="field">
          <label for="father_name">Father's / Guardian's Name</label>
          <input id="father_name" name="father_name" type="text">
        </div>
        <div class="field">
          <label for="dob">Date of Birth</label>
          <input id="dob" name="dob" type="date">
        </div>
        <div class="field">
          <label for="aadhar">Aadhar Number</label>
          <input id="aadhar" name="aadhar" type="tel" maxlength="12">
        </div>
        <div class="field">
          <label for="marital_status">Marital Status</label>
          <select id="marital_status" name="marital_status">
            <option value="">Select</option>
            <option>Single</option>
            <option>Married</option>
            <option>Other</option>
          </select>
        </div>
        <div class="field">
          <label for="gender">Gender</label>
          <select id="gender" name="gender">
            <option value="">Select</option>
            <option>Female</option>
            <option>Male</option>
            <option>Other</option>
          </select>
        </div>
      </div>
    </section>

    <section class="section" id="contact-details">
      <h2 class="section-title">Contact Details</h2>
      <div class="grid">
        <div class="field">
          <label for="phone">Mobile Number</label>
          <input id="phone" name="phone" type="tel" required>
        </div>
        <div class="field">
          <label for="email">Email Address</label>
          <input id="email" name="email" type="email">
        </div>
        <div class="field">
          <label for="state">State</label>
          <select id="state" name="state">
            <option value="">Select State</option>
            <option value="Andhra Pradesh">Andhra Pradesh</option>
            <option value="Telangana">Telangana</option>
            <option value="Karnataka">Karnataka</option>
            <option value="Tamil Nadu">Tamil Nadu</option>
          </select>
        </div>
        <div class="field">
          <label for="district">District</label>
          <select id="district" name="district" disabled>
            <option value="">Select District</option>
          </select>
        </div>
        <div class="field">
          <label for="mandal">Mandal</label>
          <select id="mandal" name="mandal" disabled>
            <option value="">Select Mandal</option>
          </select>
        </div>
        <div class="field">
          <label for="village">Village</label>
          <select id="village" name="village" disabled>
            <option value="">Select Village</option>
          </select>
        </div>
        <div class="field full">
          <label for="address">Current Address</label>
          <textarea id="address" name="address"></textarea>
        </div>
        <div class="field full">
          <label for="permanent_address">Permanent Address</label>
          <textarea id="permanent_address" name="permanent_address"></textarea>
        </div>
      </div>
    </section>

    <section class="section" id="education-details">
      <h2 class="section-title">Education Details</h2>
      <div class="grid three">
        <div class="field">
          <label for="qualification">Highest Qualification</label>
          <input id="qualification" name="qualification" type="text">
        </div>
        <div class="field">
          <label for="institution">Institution / University</label>
          <input id="institution" name="institution" type="text">
        </div>
        <div class="field">
          <label for="passing_year">Passing Year</label>
          <input id="passing_year" name="passing_year" type="text">
        </div>
      </div>
    </section>

    <section class="section" id="documents-submitted">
      <h2 class="section-title">Documents Submitted</h2>
      <p class="upload-note">Upload clear scanned copies or photos of the documents below.</p>
      <div class="grid">
        <div class="field">
          <label for="resume_upload">Resume Upload</label>
          <input id="resume_upload" class="file-input" name="resume_upload" type="file" accept=".pdf,.doc,.docx,image/*" data-file-label="resume_file_name">
          <label class="upload-box" for="resume_upload">
            <span class="upload-icon">+</span>
            <span class="upload-copy">
              <span class="upload-title">Choose resume</span>
              <span class="upload-hint">PDF, DOC, DOCX or image file</span>
            </span>
            <span id="resume_file_name" class="selected-file">No file selected</span>
          </label>
        </div>
        <div class="field upload-field">
          <label for="id_proof_upload">ID Proof Upload</label>
          <input id="id_proof_upload" class="file-input" name="id_proof_upload" type="file" accept=".pdf,image/*" data-file-label="id_proof_file_name">
          <label class="upload-box" for="id_proof_upload">
            <span class="upload-icon">+</span>
            <span class="upload-copy">
              <span class="upload-title">Choose ID proof</span>
              <span class="upload-hint">PDF, JPG, PNG or scanned image</span>
            </span>
            <span id="id_proof_file_name" class="selected-file">No file selected</span>
          </label>
        </div>
        <div class="field">
          <label for="address_proof_upload">Address Proof Upload</label>
          <input id="address_proof_upload" class="file-input" name="address_proof_upload" type="file" accept=".pdf,image/*" data-file-label="address_proof_file_name">
          <label class="upload-box" for="address_proof_upload">
            <span class="upload-icon">+</span>
            <span class="upload-copy">
              <span class="upload-title">Choose address proof</span>
              <span class="upload-hint">PDF, JPG, PNG or scanned image</span>
            </span>
            <span id="address_proof_file_name" class="selected-file">No file selected</span>
          </label>
        </div>
        <div class="field upload-field">
          <label for="certificate_upload">Certificates Upload</label>
          <input id="certificate_upload" class="file-input" name="certificate_upload[]" type="file" accept=".pdf,.doc,.docx,image/*" multiple data-file-label="certificate_file_name">
          <label class="upload-box" for="certificate_upload">
            <span class="upload-icon">+</span>
            <span class="upload-copy">
              <span class="upload-title">Choose certificates</span>
              <span class="upload-hint">Multiple PDF, DOC, DOCX or image files</span>
            </span>
            <span id="certificate_file_name" class="selected-file">No file selected</span>
          </label>
        </div>
      </div>
    </section>

    <section class="section" id="declaration">
      <h2 class="section-title">Declaration</h2>
      <p>I hereby declare that the information provided above is true and correct to the best of my knowledge.</p>
      <div class="signature-row">
        <div class="signature-line">Applicant Signature</div>
        <div class="signature-line">Date</div>
      </div>
    </section>

    <div class="actions">
      <button class="print-btn" type="button" onclick="window.print()">Print Form</button>
      <button class="submit-btn" type="submit">Submit Application</button>
    </div>
  </form>

  <script>
    document.querySelectorAll("input[type='file'][data-file-label]").forEach(function (input) {
      input.addEventListener("change", function () {
        var label = document.getElementById(input.dataset.fileLabel);
        var uploadField = input.closest(".upload-field");
        var names = Array.from(input.files).map(function (file) {
          return file.name;
        });

        label.textContent = names.length ? names.join(", ") : "No file selected";
        label.classList.toggle("has-file", names.length > 0);
        if (uploadField) {
          uploadField.classList.toggle("has-file", names.length > 0);
        }
      });
    });

    var photoInput = document.getElementById("photo_upload");
    var photoPreview = document.getElementById("photo_preview");
    var photoBox = document.querySelector(".photo-box");

    photoInput.addEventListener("change", function () {
      var file = photoInput.files[0];
      if (!file) {
        photoPreview.removeAttribute("src");
        photoBox.classList.remove("has-photo");
        return;
      }

      photoPreview.src = URL.createObjectURL(file);
      photoBox.classList.add("has-photo");
    });

    var revealObserver = "IntersectionObserver" in window
      ? new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              revealObserver.unobserve(entry.target);
            }
          });
        }, { threshold: 0.14 })
      : null;

    document.querySelectorAll(".section").forEach(function (section) {
      if (revealObserver) {
        revealObserver.observe(section);
      } else {
        section.classList.add("is-visible");
      }
    });

    var navLinks = Array.from(document.querySelectorAll(".quick-nav a"));
    var activeObserver = "IntersectionObserver" in window
      ? new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              navLinks.forEach(function (link) {
                link.classList.toggle("is-active", link.getAttribute("href") === "#" + entry.target.id);
              });
            }
          });
        }, { rootMargin: "-35% 0px -55% 0px", threshold: 0 })
      : null;

    document.querySelectorAll(".section[id]").forEach(function (section) {
      if (activeObserver) {
        activeObserver.observe(section);
      }
    });

    document.querySelector(".application-form").addEventListener("submit", function (event) {
      var firstInvalid = event.target.querySelector(":invalid");

      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.scrollIntoView({ behavior: "smooth", block: "center" });
        setTimeout(function () {
          firstInvalid.focus();
        }, 350);
      }
    });

    var locationData = {
      "Andhra Pradesh": {
        "Chittoor": {
          "Tirupati Rural": ["Avilala", "Mangalam", "Peruru"],
          "Chandragiri": ["Chandragiri", "Ithepalli", "Narasingapuram"]
        },
        "Guntur": {
          "Mangalagiri": ["Atmakur", "Nowluru", "Yerrabalem"],
          "Tenali": ["Angalakuduru", "Burripalem", "Kolakaluru"]
        }
      },
      "Telangana": {
        "Hyderabad": {
          "Shaikpet": ["Film Nagar", "Hakimpet", "Rai Durg"],
          "Secunderabad": ["Bowenpally", "Maredpally", "Trimulgherry"]
        },
        "Rangareddy": {
          "Serilingampally": ["Gachibowli", "Kondapur", "Miyapur"],
          "Rajendranagar": ["Attapur", "Budwel", "Manikonda"]
        }
      },
      "Karnataka": {
        "Bengaluru Urban": {
          "Bengaluru North": ["Jakkur", "Yelahanka", "Hebbal"],
          "Bengaluru South": ["Begur", "Kengeri", "Uttarahalli"]
        },
        "Mysuru": {
          "Mysuru": ["Chamundi Hill", "Hinkal", "Srirampura"],
          "Nanjangud": ["Devarasanahalli", "Hullahalli", "Thandavapura"]
        }
      },
      "Tamil Nadu": {
        "Chennai": {
          "Alandur": ["Adambakkam", "Nanganallur", "Pazhavanthangal"],
          "Mylapore": ["Mandaveli", "Raja Annamalai Puram", "Santhome"]
        },
        "Coimbatore": {
          "Coimbatore North": ["Ganapathy", "Kavundampalayam", "Thudiyalur"],
          "Pollachi": ["Achipatti", "Kinathukadavu", "Zamin Uthukuli"]
        }
      }
    };

    var stateSelect = document.getElementById("state");
    var districtSelect = document.getElementById("district");
    var mandalSelect = document.getElementById("mandal");
    var villageSelect = document.getElementById("village");

    function fillSelect(select, placeholder, options) {
      select.innerHTML = "";
      var placeholderOption = document.createElement("option");
      placeholderOption.value = "";
      placeholderOption.textContent = placeholder;
      select.appendChild(placeholderOption);

      options.forEach(function (optionText) {
        var option = document.createElement("option");
        option.value = optionText;
        option.textContent = optionText;
        select.appendChild(option);
      });

      select.disabled = options.length === 0;
    }

    stateSelect.addEventListener("change", function () {
      var districts = Object.keys(locationData[stateSelect.value] || {});
      fillSelect(districtSelect, "Select District", districts);
      fillSelect(mandalSelect, "Select Mandal", []);
      fillSelect(villageSelect, "Select Village", []);
    });

    districtSelect.addEventListener("change", function () {
      var stateData = locationData[stateSelect.value] || {};
      var mandals = Object.keys(stateData[districtSelect.value] || {});
      fillSelect(mandalSelect, "Select Mandal", mandals);
      fillSelect(villageSelect, "Select Village", []);
    });

    mandalSelect.addEventListener("change", function () {
      var stateData = locationData[stateSelect.value] || {};
      var districtData = stateData[districtSelect.value] || {};
      var villages = districtData[mandalSelect.value] || [];
      fillSelect(villageSelect, "Select Village", villages);
    });
  </script>
</body>
</html>
