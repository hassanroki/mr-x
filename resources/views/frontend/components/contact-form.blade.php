<!-- Page content-->
<section class="py-5">
    <div class="container px-5">
        <!-- Contact form-->
        <div class="bg-light rounded-4 py-5 px-4 px-md-5">
            <div class="text-center mb-5">
                <div class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 mb-3"><i
                        class="bi bi-envelope"></i></div>
                <h1 class="fw-bolder">Get in touch</h1>
                <p class="lead fw-normal text-muted mb-0">Lets work together!</p>
            </div>
            <div class="row gx-5 justify-content-center">
                <div class="col-lg-8 col-xl-6">

                    <form id="contactForm" data-sb-form-api-token="API_TOKEN">
                        <!-- Name input-->
                        <div class="form-floating mb-3">
                            <input class="form-control"  name="fullName" id="fullName" type="text" placeholder="Enter your name..."
                                data-sb-validations="required" />
                            <label for="fullName">Full name</label>
                        </div>
                        <!-- Email address input-->
                        <div class="form-floating mb-3">
                            <input class="form-control" name="email" id="email" type="email" placeholder="name@example.com"
                                data-sb-validations="required,email" />
                            <label for="email"">Email address</label>
                        </div>
                        <!-- Phone number input-->
                        <div class="form-floating mb-3">
                            <input class="form-control" name="phone" id="phone" type="tel" placeholder="(123) 456-7890"
                                data-sb-validations="required" />
                            <label for="phone">Phone number</label>
                        </div>
                        <!-- Message input-->
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="message" id="message" type="text" placeholder="Enter your message here..."
                                style="height: 10rem" data-sb-validations="required"></textarea>
                            <label for="message">Message</label>
                        </div>

                        <!-- Submit Button-->
                        <div class="d-grid"><button class="btn btn-primary btn-lg" id="submitButton"
                                type="submit">Submit</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        let contactForm = document.getElementById('contactForm');

        contactForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            let formData = {
                fullName: document.getElementById('fullName').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                message: document.getElementById('message').value
            };

            try {
                document.getElementById('loading-div').classList.remove('d-none');

                let result = await axios.post("/contact-request", formData);

                document.getElementById('loading-div').classList.add('d-none');

                if (result.data.success === 1) {
                    Toastify({
                        text: result.data.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "green",
                        stopOnFocus: true,
                    }).showToast();

                    contactForm.reset();
                }

            } catch (error) {
                document.getElementById('loading-div').classList.add('d-none');

                if (error.response && error.response.status === 422) {
                    let errors = error.response.data.errors;
                    Object.values(errors).forEach(errArr => {
                        Toastify({
                            text: errArr[0],
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "orange",
                            stopOnFocus: true,
                        }).showToast();
                    });
                } else {
                    Toastify({
                        text: "Server error, please try again later",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "red",
                        stopOnFocus: true,
                    }).showToast();
                }
            }
        });
    </script>
@endpush
