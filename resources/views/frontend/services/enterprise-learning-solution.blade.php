@extends('frontend.includes.master')
@section('title', 'Enterprise Learning Solutions | SZORZO')
@section('meta_description', 'Explore enterprise learning and workforce development solutions from SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Enterprise Learning <span style="color:var(--primary-brand);">Solutions</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('enterprice.formation') }}">GCC Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Enterprise Learning Solutions</span>
            </nav>
        </div>
    </section>

    <!-- Why Choose SZORZO Learning? -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Why Choose SZORZO Learning?</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Enterprise <span class="accent">Learning Solution</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Szorzo&rsquo;s Enterprise Learning Division empowers organizations with expert-led training in high-demand technologies like Artificial Intelligence, Generative AI, Cloud Computing, DevOps, and Enterprise Security. Designed for enterprises, Global Capability Centers (GCCs), and technology professionals, our programs blend theoretical foundations with hands-on laboratories and industry-recognized certifications to drive meaningful digital transformation.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Industry-Aligned Curriculum</h3>
                    <p>Our training programs are developed in collaboration with GCC leaders and technology innovators to ensure real-world relevance and immediate workplace applicability.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Expert Trainers</h3>
                    <p>Learn from certified professionals with extensive experience across Fortune 500 companies, innovative startups, and global technology enterprises.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Hands-on Projects</h3>
                    <p>We maintain 95%+ learner satisfaction ratings, with participating organizations reporting an average 30% productivity improvement within three months of program completion.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Placement Support</h3>
                    <p>All programs include preparation for globally recognized certifications from AWS, Microsoft Azure, Google Cloud, and leading cybersecurity bodies.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">05</div>
                    <h3>Flexible Learning</h3>
                    <p>Choose from live online sessions, in-person training at our Bengaluru facility, or fully customized enterprise cohorts designed around your team&rsquo;s schedule.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Programs -->
    <section class="section section--soft">
        <div class="container">
            <span class="section-badge section-badge--white">Training Programs</span>
            <h2 class="section-title" style="margin-top:16px;margin-bottom:36px;">
                Core <span class="accent">Technology</span> Programs
            </h2>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>Artificial Intelligence Foundations (4 Weeks)</h3>
                    <p>This comprehensive four-week program covers the fundamental concepts of artificial intelligence and machine learning. Participants gain hands-on experience with supervised and unsupervised learning algorithms, neural network architectures, and practical model deployment strategies across finance, healthcare, and e-commerce.</p>
                    <ul class="bullet-list">
                        <li>Machine Learning algorithm implementation and optimization</li>
                        <li>Data preprocessing, feature engineering, and model validation</li>
                        <li>Neural network design and deep learning fundamentals</li>
                        <li>Computer vision applications using CNNs and transfer learning</li>
                        <li>Natural Language Processing basics and text analytics</li>
                        <li>AI model deployment in production environments</li>
                        <li>Ethical considerations and bias mitigation in AI systems</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Generative AI Specialization (3 Weeks)</h3>
                    <p>The Generative AI program focuses on the latest developments in large language models, diffusion models, and prompt engineering techniques. This three-week intensive course prepares participants to build, fine-tune, and deploy generative AI applications responsibly within enterprise environments.</p>
                    <ul class="bullet-list">
                        <li>Understanding transformer architectures and attention mechanisms</li>
                        <li>Advanced prompt engineering for GPT-4, Claude, and Gemini</li>
                        <li>Fine-tuning LLMs for domain-specific applications</li>
                        <li>Retrieval-Augmented Generation (RAG) system design</li>
                        <li>Stable Diffusion and DALL-E for image generation</li>
                        <li>Managing hallucinations and ensuring output quality</li>
                        <li>Ethical GenAI deployment and governance frameworks</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Cloud Computing Mastery (5 Weeks)</h3>
                    <p>This five-week program provides comprehensive coverage of major cloud platforms including AWS, Microsoft Azure, and Google Cloud Platform. Participants learn to design scalable, secure, and cost-effective cloud architectures while gaining practical experience through hands-on labs and real-world migration scenarios.</p>
                    <ul class="bullet-list">
                        <li>Core services: Compute, Storage, Networking, and Databases</li>
                        <li>Cloud architecture design patterns and best practices</li>
                        <li>Multi-cloud and hybrid cloud strategies</li>
                        <li>Serverless computing with Lambda, Azure Functions, Cloud Functions</li>
                        <li>Cloud security fundamentals and identity management</li>
                        <li>Cost optimization techniques and FinOps principles</li>
                        <li>Migration planning and execution strategies</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>DevOps Excellence Program (4 Weeks)</h3>
                    <p>The four-week DevOps Excellence program equips participants with modern development operations practices essential for continuous integration, continuous delivery, and infrastructure automation.</p>
                    <ul class="bullet-list">
                        <li>CI/CD pipeline design using Jenkins, GitLab CI, GitHub Actions</li>
                        <li>Containerization with Docker and orchestration with Kubernetes</li>
                        <li>Infrastructure as Code using Terraform and CloudFormation</li>
                        <li>Configuration management with Ansible and Puppet</li>
                        <li>Monitoring and logging with Prometheus, Grafana, ELK Stack</li>
                        <li>GitOps practices and Site Reliability Engineering principles</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Enterprise Security Program (4 Weeks)</h3>
                    <p>This four-week comprehensive security training addresses modern cybersecurity challenges facing enterprises today. Participants learn to implement robust security architectures, respond to incidents effectively, and ensure compliance.</p>
                    <ul class="bullet-list">
                        <li>Zero Trust Architecture principles and implementation</li>
                        <li>Identity and Access Management (IAM) systems</li>
                        <li>Cloud security posture management (CSPM)</li>
                        <li>Threat modeling and vulnerability assessment techniques</li>
                        <li>Incident response planning and execution &amp; SOC operations</li>
                        <li>Compliance frameworks: GDPR, SOC2, ISO 27001, HIPAA</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Training Delivery Formats</h3>
                    <ul class="bullet-list">
                        <li><strong>Virtual Instructor-Led Training (VILT):</strong> Live, interactive sessions conducted via secure video conferencing platforms with real-time Q&amp;A, breakout rooms, and recorded sessions</li>
                        <li><strong>On-Site Enterprise Workshops:</strong> Customized training delivered at your facility in Bengaluru or across India</li>
                        <li><strong>Self-Paced Learning Modules:</strong> Flexible online courses with video lectures, interactive labs, and mentor support</li>
                        <li><strong>Hybrid Programs:</strong> Combination of self-paced pre-work, intensive live sessions, and post-training mentorship for optimal learning outcomes</li>
                    </ul>
                </div>
            </div>

            <div class="content-split" style="margin-top:40px;">
                <div class="info-card">
                    <h3>Corporate Training Solutions</h3>
                    <ul class="bullet-list">
                        <li>Needs assessment and skills gap analysis</li>
                        <li>Custom curriculum development aligned with business goals</li>
                        <li>Dedicated training cohorts for teams of 10+ participants</li>
                        <li>Flexible scheduling around operational requirements</li>
                        <li>Post-training support and mentorship programs</li>
                        <li>Learning management system (LMS) integration</li>
                        <li>Progress tracking and certification management</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Success Metrics and Outcomes</h3>
                    <ul class="bullet-list">
                        <li>95% average learner satisfaction score across all programs</li>
                        <li>88% certification pass rate on first attempt</li>
                        <li>30% average productivity improvement within 3 months post-training</li>
                        <li>40% reduction in time-to-deployment for trained DevOps teams</li>
                        <li>25% cost savings through optimized cloud architectures</li>
                        <li>50% faster incident response times for security-trained teams</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Get Started Today</h2>
                    <p>Ready to transform your enterprise capabilities through world-class technology training? Schedule a free consultation with our learning advisors.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Enterprise Learning Solutions']) }}" class="btn-pill">
                    <span class="btn-pill__text-wrap">
                        <span class="btn-pill__text btn-pill__text--default">Get in Touch</span>
                        <span class="btn-pill__text btn-pill__text--hover">Get in Touch</span>
                    </span>
                    <span class="btn-pill__arrow"><img src="{{ asset('frontend/images/new-ui/bc6a03eea5290efa.svg') }}" alt="" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection
