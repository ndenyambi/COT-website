@extends('layouts.app')

@section('content')
    <div id="staff-profile">
        <div class="container main-container my-5">
            <!-- Name -->
            <h1 class="staff-name d-lg-none">TCHAPGA TCHITO Chistian, PhD</h1>
            <div class="row">
                <div class="col-lg-5">
                    <img src="/storage/img/staff.png" alt="" id="staff-profile" class="img-fluid">
                </div>
                <div class="col-lg-7">
                    <!-- Name -->
                    <h1 class="staff-name d-none d-lg-inline-block">TCHAPGA TCHITO Chistian, PhD</h1>
                    <!-- Post -->
                    <h5 class="staff-post mt-3 mt-lg-0">HOD Internship</h5>
                    <!-- Short description -->
                    <p>Head of Division for Internship Department of Electrical and Electronic Engineering</p>
                    <hr>
                    <div class="section-title">
                        <h1>Professional Skills</h1>
                    </div>
                    <!-- Professional skills -->
                    <div class="bg-skills p-3">
                        <div class="row">
                            <div class="col-sm-6 mb-1">
                                <!-- One skill -->
                                <div class="skill">
                                    <div class="d-flex justify-content-between align-items-center skill-title">
                                        <span>web development</span>
                                        <span>85%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-label="Example with label"
                                            style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-1">
                                <!-- One skill -->
                                <div class="skill">
                                    <div class="d-flex justify-content-between align-items-center skill-title">
                                        <span>web development</span>
                                        <span>85%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-label="Example with label"
                                            style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-1">
                                <!-- One skill -->
                                <div class="skill">
                                    <div class="d-flex justify-content-between align-items-center skill-title">
                                        <span>web development</span>
                                        <span>85%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-label="Example with label"
                                            style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-1">
                                <!-- One skill -->
                                <div class="skill">
                                    <div class="d-flex justify-content-between align-items-center skill-title">
                                        <span>web development</span>
                                        <span>85%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-label="Example with label"
                                            style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row my-5">
                <!-- quick contact -->
                <div class="col-lg-4 mb-3">
                    <div class="bg-skills p-3" id="quick-contact">
                        <h4 class="text-capitalize">quick contact</h4>
                        <div class="mt-2">
                            <div class="contact-info">
                                <div><i class="fas fa-envelope"></i></div>
                                <a href="mailTo:tchapga.christian@ubuea.cm">
                                    tchapga.christian@ubuea.cm
                                </a>
                            </div>
                            <div class="contact-info">
                                <div><i class="fas fa-phone-alt"></i></div>
                                <div>
                                    (+237) 699018486
                                    </d>
                                </div>
                            </div>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-facebook"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- degrees -->
                <div class="col-lg-4 mb-3 mt-3 mt-lg-0">
                    <div class="section-title">
                        <h1>degrees acquired</h1>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">PhD in Electronics (2019)</li>
                        <li class="list-group-item">MSc in Electronics (2010)</li>
                        <li class="list-group-item">B-Tech in Electrical Engineering (2007)</li>
                        <li class="list-group-item">DUT (Diplome Universitaire de Technology) (2005)</li>
                        <li class="list-group-item">A-Level (Baccalauréat F2) in Electronics (2003)</li>
                    </ul>
                </div>
                <!-- courses taught -->
                <div class="col-lg-4">
                    <div class="section-title">
                        <h1>courses taught</h1>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">CEC621: ARTIFICIAL INTELLIGENCE</li>
                        <li class="list-group-item">CEC319: DYNAMIC WEB DESIGN</li>
                        <li class="list-group-item">CEC323: ARTIFICIAL INTELLIGENCE</li>
                        <li class="list-group-item">CEC221: STATIC WEB DESIGN</li>
                    </ul>
                </div>
            </div>
            <!-- Biography -->
            <div class="section-title">
                <h1>biography</h1>
            </div>
            <p>
                I'm initially a trained Technician in Electronics, because I got my A-Level in Electronics from Lycée
                Technique Nkol-bisson Yaoundé (2003); Aftewards I obtained a DUT (Diplôme Universitaire de Technology) in
                University of Dschang/IUT-FOSTO VICTOR (2005);
                I acquired the qualification of Engineer through my Bachelor of Technology in ELECTRICAL ENGINEERING in 2007
                from the same school. Thereafter, I obtained a MSc in electronics from the Department of Physics (2010), I
                Defended my PhD in
                Electronics under the Topic: Intelligent Systems for remote diagnosis of cardiovascular diseases, where I
                actually further my skills in AI and IOT…. I have been teaching electronics and computer engineering courses
                in higher institutions
            </p>
            <p>
                of learning. I also participated in the elaboration of revised B-Tech programs and syllabuses the
                departments of Electrical and Electronic Engineering and Computer Engineering, in HND programs, specifically
                in the specialty Information and Communication
                Technology (ICT). I have been coordinating that programme where we obtained a success rate of 100%. In
                addition to that, I have been supervising several final year projects, and Masters of Technology in various
                schools across the country
                and outside. I published several articles in peer reviewed international journals. I have participated to
                various training, workshops, seminars world wide. I was crowned Best young Cameroonian inventor in 2017, by
                OAPI (African Organization
            </p>
            <p>
                of Intellectual Property) Because I was among the first staff recruited by the head of state, I was posted
                to College of Technology (COT) of the University of Buea in January 2012 that was only one-year-old, I have
                to closely work with administration
                cumulatively with my academic duties. I have been assigned so many administrative tasks: students
                registration enrolment to the online Management system, as Level 400 (Year 3) coordinator, project
                coordinator, I was later on assigned the
                task to contact companies for students’ placements… from there I was officially appointed Head of Division
                for Internship in college of Technology in August 2017. My main activity has been to coordinate Internship’s
                activities,
            </p>
            <p>
                to fetch placements for students, coordinate staffs and allocate supervisors for students, then organize
                defense panels for both B-Tech and HND programme. I was appointed Specialty Coordinator for ICT (Information
                and Communication Technology), I was
                then responsible of the administration of the specialty and the execution of teaching. I’m the coordinator
                of the COT-SFP (College of Technology – School Factory Project), this unit is in charge of incubating small
                projects from the design
                stage (where applicable) to maturation and commercialization. My task is to coordinate projects and meetings
                according to the targets we have meet up with through out the year. I’m also the Focal point of the of
                Ministry of Mines, Industry
                and Technological Development (MINMIDT), my role is coordinate the activity of the Technology and Innovation
                Support Centres (TISC) which is hosted in the University of Buea.
            </p>
            <!-- Books and publications -->
            <div class="section-title mt-5">
                <h1>books and publications</h1>
            </div>
            <div class="list-group list-group-flush list-group-numbered">
                <a href="https://www.researchgate.net/profile/Christian-Tchapga-Tchito" target="_blank"
                    class="list-group-item list-group-item-action">
                    Reseach gate profile
                </a>
                <a href="https://doi.org/10.1140/epjs/s11734-021-00137-6" target="_blank"
                    class="list-group-item list-group-item-action">
                    T. Njitacke, M. E. Sone, T. F. Fozin, N. Tsafack, G. D. Leutcho, C. T. Tchapga, Control of
                    multistability with selection of chaotic attractor: application to image encryption, SPRINGER Eur. Phys.
                    J. Spec. Top. (2021).
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    T. Tchapga, T. A. Mih,A. Tchagna Kouanou,T. Fozin, P.K. Kuetche, B. A. Mezatio, D. Tchiotsop Biomedical
                    Image Classification in a Big Data Architecture Using Machine Learning Algorithms, Journal of Healthcare
                    Engineering, May 2021(2):1-11, DOI: 10.1155/2021/9998819
                </a>
            </div>
            <!-- Conferences and submits -->
            <div class="section-title mt-3">
                <h1>Conferences and submits</h1>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">December 2012 University of Yaoundé 1, CAMEROON PHYSICS SOCEITY Conference,
                    Participant</li>
                <li class="list-group-item">December 2015 University of Yaoundé 1, CAMEROON PHYSICS SOCEITY Conference:
                    University of Yaoundé 1 Poster : Development of a cost-effective ARDUINO based automatic BIRD-EGG
                    incubator</li>
                <li class="list-group-item">December 2017 University of Yaoundé 1, (CAMEROON) CAMEROON PHYSICS SOCEITY :
                    University de Yaoundé 1 Speech : Intelligent System For Remote Cardiovascular Diseases Prognosis</li>
                <li class="list-group-item">October 2019 University of Dodoma (Tanzania) The 4th African Community Network
                    Summit in Dodoma from October 28 to November 2, 2019</li>
            </ul>
            <!-- Certifications and trainings -->
            <div class="section-title mt-3">
                <h1>Certifications and trainings</h1>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">20 October to 26 November 2009, Trieste (Italy) Participated and completed the
                    Advanced Training Course on FPGA Design and VHDL for Hardware Simulation and Synthesis Abdus Salam
                    International Centre for Theoretical Physics (ICTP)</li>
                <li class="list-group-item">20 November 2017 to 01 December 2017, Trieste (Italy), Advanced School on
                    Programmable System-on-Chip for Scientific Instrumentation Abdus Salam International Centre for
                    Theoretical Physics (ICTP)</li>
            </ul>
            <!-- Distinctions -->
            <div class="section-title mt-3">
                <h1>Distinctions</h1>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Best young Cameroonian Inventor, (July 2017) awarded by African International
                    Property Organization (OAPI) during National Open Day organized by Ministry of Mines and Technological
                    development (MINMIDT) for the invention; “E-SOCKET”, (Electronic
                    Power distributor, Network controlled) – “ IoT based Power Distributor” (Internet of Things)</li>
            </ul>
        </div>
    @endsection
