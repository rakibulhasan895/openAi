@extends('admin.app')

@section('admin_content')

<style>
    body {
        background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .wizard-wrapper {
        max-width: 900px;
        margin: auto;
    }
    .wizard-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }
     .wizard-header {
        background: #0d6efd;
        color: #fff;
        padding: 30px;
        text-align: center;
    }
    .wizard-header h2 {
        margin: 0;
        font-weight: 600;
    }
    .nav-tabs {
        border-bottom: none;
        background: #f8f9fa;
		padding: 10px;
    }
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        padding: 12px 18px;
        border: none;
        border-radius: 0;
        transition: all 0.3s ease;
		padding-right: 30px;
		padding-left: 30px;
    }
    .nav-tabs .nav-link.active {
        background: #0d6efd;
        color: #fff;
        font-weight: 600;
    }
    .tab-content {
        padding: 30px;
		padding-left: 80px;
		padding-right: 80px;
        background: #fff;
        animation: fadeIn 0.4s ease-in-out;
    }
	.tab-pane {
		padding-left: 30px;
		padding-right: 30px;
	}
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .progress {
        height: 8px;
        background-color: #e9ecef;
    }
    .progress-bar {
        background-color: #0d6efd;
        transition: width 0.3s ease;
    }
    .form-label {
        font-weight: 500;
    }
    .btn {
        padding: 10px 20px;
        font-weight: 500;
    }
</style>

<div class="container mt-5">
    <div class="wizard-card">
        <!-- Header -->
    <div class="wizard-header">
        <h2>Step 3 – Complete Your Profile</h2>
        <p class="mb-0">Please provide accurate information for verification.</p>
    </div>

    

    <!-- Tabs -->
    <ul class="nav nav-tabs justify-content-center" id="profileTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="step1-tab" data-bs-toggle="tab" data-bs-target="#step1" type="button" role="tab">1. Choose ID</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="step2-tab" data-bs-toggle="tab" data-bs-target="#step2" type="button" role="tab">2. Upload</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="step3-tab" data-bs-toggle="tab" data-bs-target="#step3" type="button" role="tab">3. Personal Info</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="step4-tab" data-bs-toggle="tab" data-bs-target="#step4" type="button" role="tab">4. Submit</button>
        </li>
    </ul>
	
	<!-- Progress Bar -->
    <div class="progress" id="progressBarContainer">
        <div class="progress-bar" role="progressbar" style="width: 25%;" id="progressBar"></div>
    </div>
	
	<!-- Progress Bar -->

        <form action="" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf

                <div class="tab-content" id="profileTabContent">
                    
                    <!-- Step 1 -->
                    <div class="tab-pane fade show active" id="step1" role="tabpanel">
                        <h5 class="fw-bold">Choose Your Identification Document</h5>
                        <p class="text-muted">Select the type of ID you will use for verification.</p>
                        <select name="document_type" class="form-select mt-3" required>
                            <option selected disabled value="">-- Select Document Type --</option>
                            <option value="passport">Passport</option>
                            <option value="nid">National ID Card</option>
                            <option value="license">Driving License</option>
                        </select>
                        <div class="invalid-feedback">Please select a document type.</div>
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-primary next-step" data-next="#step2">Next</button>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="tab-pane fade" id="step2" role="tabpanel">
                        <h5 class="fw-bold">Upload Your Selected Document</h5>
                        <p class="text-muted">Make sure the document is clear and readable.</p>
                        <input type="file" name="document_file" class="form-control mt-3" required>
                        <div class="invalid-feedback">Please upload your document.</div>
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary prev-step" data-prev="#step1">Back</button>
                            <button type="button" class="btn btn-primary next-step" data-next="#step3">Next</button>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="tab-pane fade" id="step3" role="tabpanel">
                        <h5 class="fw-bold">Fill in Your Personal Information</h5>
                        <p class="text-muted">Enter your details exactly as they appear on your ID.</p>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required>
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" required>
                            <div class="invalid-feedback">Please enter your date of birth.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Residential Address</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                            <div class="invalid-feedback">Please enter your address.</div>
                        </div>
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary prev-step" data-prev="#step2">Back</button>
                            <button type="button" class="btn btn-primary next-step" data-next="#step4">Next</button>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="tab-pane fade" id="step4" role="tabpanel">
                        <h5 class="fw-bold">Review & Submit</h5>
                        <p class="text-muted">Please review the information before submitting.</p>
                        <ul class="list-group mb-3">
                            <li class="list-group-item">Document Type: <strong id="review_document_type"></strong></li>
                            <li class="list-group-item">Full Name: <strong id="review_full_name"></strong></li>
                            <li class="list-group-item">Date of Birth: <strong id="review_dob"></strong></li>
                            <li class="list-group-item">Address: <strong id="review_address"></strong></li>
                        </ul>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary prev-step" data-prev="#step3">Back</button>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>

                </div>
            </form>
    </div>
</div>

<script>
    // Tab navigation
    document.querySelectorAll('.next-step').forEach(button => {
        button.addEventListener('click', function () {
            const form = document.querySelector('form');
            if (form.checkValidity()) {
                const nextTab = document.querySelector(this.dataset.next + '-tab');
                nextTab.click();
                updateProgress(nextTab);
            } else {
                form.classList.add('was-validated');
            }
        });
    });

    document.querySelectorAll('.prev-step').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelector(this.dataset.prev + '-tab').click();
            updateProgress(document.querySelector(this.dataset.prev + '-tab'));
        });
    });

    function updateProgress(tab) {
        const index = Array.from(document.querySelectorAll('#profileTab .nav-link')).indexOf(tab);
        const progress = ((index + 1) / 4) * 100;
        document.getElementById('progressBar').style.width = progress + '%';
    }
</script>

@endsection
