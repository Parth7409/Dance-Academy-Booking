<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Lead Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .alert {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4">Lead Submission Form</h2>
            <div class="alert" id="form-message"></div>
            <form id="leadForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="source_of_lead" class="form-label">Source of Lead</label>
                    <input type="text" class="form-control" id="source_of_lead" name="source_of_lead">
                </div>
                <div class="mb-3">
                    <label for="contact" class="form-label">Contact</label>
                    <input type="tel" class="form-control" id="contact" name="contact" required>
                </div>
                <div class="mb-3">
                    <label for="admission_date" class="form-label">Admission Date</label>
                    <input type="date" class="form-control" id="admission_date" name="admission_date" required>
                </div>
                <div class="mb-3">
                    <label for="fees" class="form-label">Fees</label>
                    <input type="number" step="0.01" class="form-control" id="fees" name="fees" required>
                </div>
                <div class="mb-3">
                    <label for="fees_submitted_date" class="form-label">Fees Submitted Date</label>
                    <input type="date" class="form-control" id="fees_submitted_date" name="fees_submitted_date" required>
                </div>
                <div class="mb-3">
                    <label for="next_fee_date" class="form-label">Next Fee Date</label>
                    <input type="date" class="form-control" id="next_fee_date" name="next_fee_date" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Activity</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="activity[]" value="Dance" id="activity_dance">
                            <label class="form-check-label" for="activity_dance">Dance</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="activity[]" value="Music" id="activity_music">
                            <label class="form-check-label" for="activity_music">Music</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="activity[]" value="Art" id="activity_art">
                            <label class="form-check-label" for="activity_art">Art</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        $(document).ready(function() {
            $('#leadForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: 'submit_form.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        const alertDiv = $('#form-message');
                        alertDiv.removeClass('alert-success alert-danger').show();
                        if (response.status === 'success') {
                            alertDiv.addClass('alert-success').text(response.message);
                            $('#leadForm')[0].reset();
                        } else {
                            alertDiv.addClass('alert-danger').text(response.message);
                        }
                        setTimeout(() => alertDiv.fadeOut(), 3000);
                    },
                    error: function() {
                        $('#form-message')
                            .removeClass('alert-success')
                            .addClass('alert-danger')
                            .text('An error occurred. Please try again.')
                            .show();
                        setTimeout(() => $('#form-message').fadeOut(), 3000);
                    }
                });
            });
        });
    </script>
</body>
</html>