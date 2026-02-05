<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <title>Loan Application Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2 class="mb-4">ពាក្យសុំកម្ចី (Loan Application)</h2>

  <div class="card">
    <div class="card-body">
      <form>
        <!-- Applicant Name -->
        <div class="mb-3">
          <label for="applicantName" class="form-label">ឈ្មោះអតិថិជន</label>
          <input type="text" class="form-control" id="applicantName" placeholder="បញ្ចូលឈ្មោះអតិថិជន">
        </div>

        <!-- Loan Type -->
        <div class="mb-3">
          <label for="loanType" class="form-label">ប្រភេទកម្ចី</label>
          <select class="form-select" id="loanType">
            <option selected disabled>-- ជ្រើសរើសប្រភេទកម្ចី --</option>
            <option>🏠 កម្ចីផ្ទះ</option>
            <option>🚗 កម្ចីរថយន្ត</option>
            <option>💼 កម្ចីអាជីវកម្ម</option>
            <option>👤 កម្ចីផ្ទាល់ខ្លួន</option>
          </select>
        </div>

        <!-- Loan Amount -->
        <div class="mb-3">
          <label for="loanAmount" class="form-label">ចំនួនប្រាក់ ($)</label>
          <input type="number" class="form-control" id="loanAmount" placeholder="បញ្ចូលចំនួនប្រាក់">
        </div>

        <!-- Loan Duration -->
        <div class="mb-3">
          <label for="loanDuration" class="form-label">រយៈពេល (ខែ)</label>
          <input type="number" class="form-control" id="loanDuration" placeholder="បញ្ចូលរយៈពេលខ្ចី">
        </div>

        <!-- Purpose -->
        <div class="mb-3">
          <label for="loanPurpose" class="form-label">គោលបំណង</label>
          <textarea class="form-control" id="loanPurpose" rows="3" placeholder="សូមបញ្ជាក់គោលបំណងនៃការខ្ចីប្រាក់"></textarea>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-success">ដាក់ស្នើពាក្យសុំកម្ចី</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
