  
   <div class="d-flex align-items-center gap-2 mb-1">
                            <h1 class="page-title mb-0">
                                Assalamu alaikum, {{ $firstName }}
                            </h1>

                            <span class="badge rounded-pill text-bg-success">
                                {{ $userTypeLabel }}
                            </span>
                        </div>

                        <p class="page-sub">
                            Here's what's happening across ZFI's programs
                            and admissions today,
                            {{ now()->format('M d, Y') }}.
                        </p>
  
  <!-- CHARTS ROW -->
                <div class="row-gap grid-8-4 fade-in">
                    <div class="card-zfi">
                        <div class="card-head">
                            <div>
                                <h6>Enrollment &amp; Applications</h6>
                                <span class="muted">Monthly trend across all programs</span>
                            </div>
                            <div class="range-toggle">
                                <button class="active" onclick="renderTrendChart('term')">This Term</button>
                                <button onclick="renderTrendChart('year')">Full Year</button>
                            </div>
                        </div>
                        <canvas id="trendChart" height="110"></canvas>
                    </div>
                    <div class="card-zfi">
                        <div class="card-head">
                            <div>
                                <h6>Program Distribution</h6>
                                <span class="muted">Share of active students</span>
                            </div>
                        </div>
                        <canvas id="donutChart" height="180"></canvas>
                        <div class="legend-list">
                            <div class="legend-row"><span class="legend-dot"
                                    style="background:var(--accent)"></span>Graduate Certificate <span
                                    class="val">38%</span></div>
                            <div class="legend-row"><span class="legend-dot"
                                    style="background:var(--zfi-green-600)"></span>Masters of Arts <span
                                    class="val">31%</span></div>
                            <div class="legend-row"><span class="legend-dot"
                                    style="background:var(--info)"></span>Professional Doctorate <span
                                    class="val">14%</span></div>
                            <div class="legend-row"><span class="legend-dot"
                                    style="background:var(--zfi-ink-300)"></span>Fellowship <span
                                    class="val">17%</span></div>
                        </div>
                    </div>
                </div>

                <!-- FOOTPRINT + APPLICATIONS -->
                <div class="row-gap grid-4-8 fade-in">
                    <div class="card-zfi">
                        <div class="card-head">
                            <div>
                                <h6>Global Footprint</h6><span class="muted">Top countries by students</span>
                            </div>
                        </div>
                        <div class="country-row">
                            <div class="top"><span>🇵🇰 Pakistan</span><span>212</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:86%"></div>
                            </div>
                        </div>
                        <div class="country-row">
                            <div class="top"><span>🇳🇬 Nigeria</span><span>178</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:72%"></div>
                            </div>
                        </div>
                        <div class="country-row">
                            <div class="top"><span>🇺🇸 United States</span><span>151</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:61%"></div>
                            </div>
                        </div>
                        <div class="country-row">
                            <div class="top"><span>🇮🇩 Indonesia</span><span>124</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:50%"></div>
                            </div>
                        </div>
                        <div class="country-row">
                            <div class="top"><span>🇹🇷 Türkiye</span><span>97</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:40%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card-zfi">
                        <div class="card-head">
                            <div>
                                <h6>Recent Applications</h6><span class="muted">27 awaiting review</span>
                            </div>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" style="width:auto;font-size:12.5px;"
                                    id="statusFilter">
                                    <option value="all">All Statuses</option>
                                    <option value="review">Under Review</option>
                                    <option value="accepted">Accepted</option>
                                    <option value="waitlist">Waitlisted</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table-zfi" id="appTable">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Program</th>
                                        <th>Country</th>
                                        <th>Submitted</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr data-status="review">
                                        <td>
                                            <div class="applicant">
                                                <div class="ai">AY</div>
                                                <div>
                                                    <div class="an">Amina Yusuf</div>
                                                    <div class="ap">Fellowship</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Fellowship</td>
                                        <td>Nigeria</td>
                                        <td>Aug 24, 2026</td>
                                        <td><span class="badge-status badge-review">Under Review</span></td>
                                        <td><button class="row-action"><i class="bi bi-three-dots"></i></button></td>
                                    </tr>
                                    <tr data-status="accepted">
                                        <td>
                                            <div class="applicant">
                                                <div class="ai">KH</div>
                                                <div>
                                                    <div class="an">Kamal Haidari</div>
                                                    <div class="ap">Masters of Arts</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Masters of Arts</td>
                                        <td>Afghanistan</td>
                                        <td>Aug 21, 2026</td>
                                        <td><span class="badge-status badge-accepted">Accepted</span></td>
                                        <td><button class="row-action"><i class="bi bi-three-dots"></i></button></td>
                                    </tr>
                                    <tr data-status="waitlist">
                                        <td>
                                            <div class="applicant">
                                                <div class="ai">SR</div>
                                                <div>
                                                    <div class="an">Sofia Rahman</div>
                                                    <div class="ap">Grad. Certificate</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Graduate Certificate</td>
                                        <td>Indonesia</td>
                                        <td>Aug 19, 2026</td>
                                        <td><span class="badge-status badge-waitlist">Waitlisted</span></td>
                                        <td><button class="row-action"><i class="bi bi-three-dots"></i></button></td>
                                    </tr>
                                    <tr data-status="review">
                                        <td>
                                            <div class="applicant">
                                                <div class="ai">MO</div>
                                                <div>
                                                    <div class="an">Mustafa Okoye</div>
                                                    <div class="ap">Prof. Doctorate</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Professional Doctorate</td>
                                        <td>Kenya</td>
                                        <td>Aug 17, 2026</td>
                                        <td><span class="badge-status badge-review">Under Review</span></td>
                                        <td><button class="row-action"><i class="bi bi-three-dots"></i></button></td>
                                    </tr>
                                    <tr data-status="rejected">
                                        <td>
                                            <div class="applicant">
                                                <div class="ai">LT</div>
                                                <div>
                                                    <div class="an">Layla Toure</div>
                                                    <div class="ap">Grad. Certificate</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Graduate Certificate</td>
                                        <td>Senegal</td>
                                        <td>Aug 14, 2026</td>
                                        <td><span class="badge-status badge-rejected">Rejected</span></td>
                                        <td><button class="row-action"><i class="bi bi-three-dots"></i></button></td>
                                    </tr>
                                    <tr data-status="accepted">
                                        <td>
                                            <div class="applicant">
                                                <div class="ai">BU</div>
                                                <div>
                                                    <div class="an">Bilal Umar</div>
                                                    <div class="ap">Fellowship</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Fellowship</td>
                                        <td>United Kingdom</td>
                                        <td>Aug 11, 2026</td>
                                        <td><span class="badge-status badge-accepted">Accepted</span></td>
                                        <td><button class="row-action"><i class="bi bi-three-dots"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="muted small">Showing 6 of 327</span>
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled"><a class="page-link">‹</a></li>
                                    <li class="page-item active"><a class="page-link">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">›</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- PROGRAMS -->
                <div class="card-head fade-in" style="margin-top:6px;">
                    <div>
                        <h6 class="font-display" style="font-size:18px;">Programs Overview</h6><span
                            class="muted">Cohort capacity for Fall 2026</span>
                    </div>
                    <a href="#" class="btn-outline-soft">View All Programs</a>
                </div>
                <div class="program-grid fade-in">
                    <div class="program-card">
                        <span class="program-tag">Certificate</span>
                        <h6>Graduate Certificate</h6>
                        <div class="program-meta">142 applicants · Cohort starts Oct 6</div>
                        <div class="program-progress">
                            <div class="top"><span>Seats filled</span><span>78/90</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:87%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="program-card">
                        <span class="program-tag">Graduate</span>
                        <h6>Masters of Arts</h6>
                        <div class="program-meta">96 applicants · Cohort starts Oct 6</div>
                        <div class="program-progress">
                            <div class="top"><span>Seats filled</span><span>52/70</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:74%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="program-card">
                        <span class="program-tag">Doctorate</span>
                        <h6>Professional Doctorate</h6>
                        <div class="program-meta">31 applicants · Cohort starts Jan 12</div>
                        <div class="program-progress">
                            <div class="top"><span>Seats filled</span><span>14/25</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:56%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="program-card">
                        <span class="program-tag">Fellowship</span>
                        <h6>Fellowship</h6>
                        <div class="program-meta">58 applicants · Cohort starts Nov 3</div>
                        <div class="program-progress">
                            <div class="top"><span>Seats filled</span><span>21/30</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:70%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EVENTS + ACTIVITY -->
                <div class="row-gap grid-4-8 fade-in">
                    <div class="card-zfi">
                        <div class="card-head">
                            <div>
                                <h6>Upcoming Events</h6>
                            </div>
                        </div>
                        <div class="event-item">
                            <div class="event-date">
                                <div class="d">03</div>
                                <div class="m">Sep</div>
                            </div>
                            <div>
                                <div class="event-title">Admissions Committee Review</div>
                                <div class="event-sub">10:00 AM · Virtual</div>
                            </div>
                        </div>
                        <div class="event-item">
                            <div class="event-date">
                                <div class="d">09</div>
                                <div class="m">Sep</div>
                            </div>
                            <div>
                                <div class="event-title">Fellowship Cohort Interviews</div>
                                <div class="event-sub">All day · ZFI Campus</div>
                            </div>
                        </div>
                        <div class="event-item">
                            <div class="event-date">
                                <div class="d">21</div>
                                <div class="m">Sep</div>
                            </div>
                            <div>
                                <div class="event-title">Partner Roundtable — NAMA Foundation</div>
                                <div class="event-sub">2:00 PM · Hybrid</div>
                            </div>
                        </div>
                        <div class="event-item">
                            <div class="event-date">
                                <div class="d">06</div>
                                <div class="m">Oct</div>
                            </div>
                            <div>
                                <div class="event-title">Fall Cohort Orientation</div>
                                <div class="event-sub">9:00 AM · All Programs</div>
                            </div>
                        </div>
                    </div>

                    <div class="card-zfi">
                        <div class="card-head">
                            <div>
                                <h6>Recent Activity</h6>
                            </div>
                        </div>
                        <div class="feed-item">
                            <div class="feed-dot"><i class="bi bi-file-earmark-check"></i></div>
                            <div>
                                <div class="feed-text"><b>Kamal Haidari's</b> application moved to <b>Accepted</b>
                                </div>
                                <div class="feed-time">32 minutes ago</div>
                            </div>
                        </div>
                        <div class="feed-item">
                            <div class="feed-dot"><i class="bi bi-person-plus"></i></div>
                            <div>
                                <div class="feed-text">New application received for <b>Fellowship</b></div>
                                <div class="feed-time">2 hours ago</div>
                            </div>
                        </div>
                        <div class="feed-item">
                            <div class="feed-dot"><i class="bi bi-diagram-3"></i></div>
                            <div>
                                <div class="feed-text">MOU renewed with <b>NAMA Foundation</b></div>
                                <div class="feed-time">Yesterday, 4:15 PM</div>
                            </div>
                        </div>
                        <div class="feed-item">
                            <div class="feed-dot"><i class="bi bi-journal-richtext"></i></div>
                            <div>
                                <div class="feed-text">New publication submitted to <b>Research &amp; Publications</b>
                                </div>
                                <div class="feed-time">Yesterday, 11:02 AM</div>
                            </div>
                        </div>
                        <div class="feed-item">
                            <div class="feed-dot"><i class="bi bi-mortarboard"></i></div>
                            <div>
                                <div class="feed-text">Cohort 11 marked <b>Graduated</b> — 38 alumni added</div>
                                <div class="feed-time">Aug 25, 2026</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PARTNERS -->
                <div class="card-head fade-in" style="margin-top:6px;">
                    <div>
                        <h6 class="font-display" style="font-size:18px;">Institutional Partners</h6><span
                            class="muted">Academic, humanitarian &amp; development partners</span>
                    </div>
                </div>
                <div class="partner-strip fade-in">
                    <div class="partner-card">
                        <div class="partner-logo"><i class="bi bi-bank"></i></div>
                        <div class="pn">Lilly Family School of Philanthropy</div>
                        <div class="pt">Academic Partner</div>
                    </div>
                    <div class="partner-card">
                        <div class="partner-logo"><i class="bi bi-heart"></i></div>
                        <div class="pn">Zakat Foundation of America</div>
                        <div class="pt">Humanitarian Partner</div>
                    </div>
                    <div class="partner-card">
                        <div class="partner-logo"><i class="bi bi-building"></i></div>
                        <div class="pn">NAMA Foundation</div>
                        <div class="pt">Development Partner</div>
                    </div>
                    <div class="partner-card">
                        <div class="partner-logo"><i class="bi bi-globe"></i></div>
                        <div class="pn">Africa Education &amp; Development Trust</div>
                        <div class="pt">Education Partner</div>
                    </div>
                </div>

                <div class="app-footer">
                    <span>© 2026 Zakat Foundation Institute. Admin Console v1.0</span>
                    <span>Built for zfinstitutes.com</span>
                </div>