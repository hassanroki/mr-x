<!-- Projects Section-->
<section class="py-5">
    <div class="container px-5 mb-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">Projects</span></h1>
        </div>
        <div class="row gx-5 justify-content-center">
            <div class="col-lg-11 col-xl-9 col-xxl-8" id="project-list">
                <!-- Project Card 1-->

            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        // Add any JavaScript related to the project list here
        showProjectDetails();
        async function showProjectDetails() {
            let URL = "/project-data";
            try {
                // Loadin
                document.getElementById('loading-div').classList.remove('d-none');
                let response = await axios.get(URL);
                document.getElementById('loading-div').classList.add('d-none');
                response.data.forEach(project => {
                    document.getElementById('project-list').innerHTML += (`<div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center">
                            <div class="p-5">
                                <h2 class="fw-bolder">${project.title}</h2>
                                <p>${project.details}</p>
                                   <a href="${project.previewLink}" target="_blank" class="btn btn-primary btn-lg px-4 me-sm-3">View Project</a>
                            </div>
                            <img class="img-fluid" src="${project.thumbnailLink}" alt="..." />
                        </div>
                    </div>
                </div>`);
                });
            } catch (error) {
                document.getElementById('loading-div').classList.add('d-none');
                console.error("Error fetching project data:", error);
            }
        }
    </script>
@endpush
