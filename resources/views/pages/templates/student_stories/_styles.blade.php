<style>

/* =========================================================
   STUDENT SUCCESS STORIES
========================================================= */

.zfi-success-section,
.zfi-success-section * {
    box-sizing: border-box;
}

.zfi-success-section {
    --success-blue: #055296;
    --success-blue-dark: #033f78;
    --success-green: #82B295;
    --success-dark: #21384b;
    --success-text: #5f6f7c;
    --success-white: #ffffff;

    position: relative;
    overflow: hidden;
    padding: 100px 0;

    background:
        linear-gradient(
            180deg,
            #ffffff 0%,
            #f7fafc 48%,
            #eef5f8 100%
        );
}


/* =========================================================
   BACKGROUND DECORATION
========================================================= */

.zfi-success-decoration {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.zfi-success-decoration-one {
    top: -170px;
    right: -170px;
    width: 430px;
    height: 430px;

    border:
        75px solid
        rgba(130, 178, 149, 0.10);
}

.zfi-success-decoration-two {
    bottom: -250px;
    left: -180px;
    width: 500px;
    height: 500px;

    background:
        rgba(133, 167, 213, 0.08);
}


/* =========================================================
   HEADER
========================================================= */

.zfi-success-header {
    margin-bottom: 36px;
    text-align: center;
}

.zfi-success-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    margin-bottom: 16px;
    padding: 9px 18px;

    border:
        1px solid rgba(5, 82, 150, .11);

    border-radius: 50px;

    background:
        rgba(130, 178, 149, .12);

    color: var(--success-blue);

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}

.zfi-success-eyebrow i {
    color: var(--success-green);
}

.zfi-success-header h2 {
    margin: 0 0 18px;

    color: var(--success-dark);

    font-family: "Poppins", sans-serif;
    font-size: clamp(34px, 4vw, 48px);
    font-weight: 700;
    line-height: 1.18;
}

.zfi-success-header h2 span {
    color: var(--success-blue);
}

.zfi-success-header p {
    max-width: 790px;
    margin: 0 auto;

    color: var(--success-text);

    font-family: "Poppins", sans-serif;
    font-size: 15px;
    line-height: 1.9;
}

.zfi-success-heading-line {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}

.zfi-success-heading-line::before,
.zfi-success-heading-line::after {
    width: 38px;
    height: 2px;
    margin-top: 5px;

    background:
        rgba(5, 82, 150, .18);

    content: "";
}

.zfi-success-heading-line span {
    width: 10px;
    height: 10px;
    margin: 1px 8px 0;

    border-radius: 50%;

    background:
        var(--success-green);

    box-shadow:
        0 0 0 5px
        rgba(130, 178, 149, .15);
}


/* =========================================================
   VALUE LABELS
========================================================= */

.zfi-success-values {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;

    margin-bottom: 35px;
}

.zfi-success-value {
    display: inline-flex;
    align-items: center;
    gap: 10px;

    padding: 8px 15px 8px 9px;

    border: 1px solid #e1e9ef;
    border-radius: 50px;

    background: #ffffff;

    box-shadow:
        0 8px 28px
        rgba(23, 62, 92, .06);

    color: #526777;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;
}

.zfi-success-value-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 31px;
    height: 31px;

    border-radius: 50%;

    background:
        rgba(130, 178, 149, .16);

    color: var(--success-blue);
}


/* =========================================================
   FILTERS
========================================================= */

.zfi-success-filters {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 9px;

    margin-bottom: 45px;
}

.zfi-success-filter {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    min-height: 43px;
    padding: 10px 19px;

    border: 1px solid #dbe5ec;
    border-radius: 50px;

    background: #ffffff;
    color: #5a6d7a;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;

    cursor: pointer;

    box-shadow:
        0 6px 20px
        rgba(28, 67, 96, .05);

    transition:
        background .3s ease,
        border-color .3s ease,
        color .3s ease,
        transform .3s ease,
        box-shadow .3s ease;
}

.zfi-success-filter:hover,
.zfi-success-filter.active {
    border-color:
        var(--success-blue);

    background:
        var(--success-blue);

    color:
        var(--success-white);

    box-shadow:
        0 10px 28px
        rgba(5, 82, 150, .18);

    transform:
        translateY(-2px);
}

.zfi-success-filter.active i {
    color:
        var(--success-green);
}


/* =========================================================
   CARDS
========================================================= */

.zfi-success-item.zfi-hidden {
    display: none;
}

.zfi-success-card {
    height: 100%;
    overflow: hidden;

    border: 1px solid #e0e8ee;
    border-radius: 24px;

    background: #ffffff;

    box-shadow:
        0 14px 45px
        rgba(23, 58, 84, .08);

    transition:
        border-color .35s ease,
        box-shadow .35s ease,
        transform .35s ease;
}

.zfi-success-card:hover {
    border-color:
        rgba(130, 178, 149, .65);

    box-shadow:
        0 27px 60px
        rgba(23, 58, 84, .15);

    transform:
        translateY(-9px);
}


/* =========================================================
   MEDIA
========================================================= */

.zfi-success-media {
    position: relative;
    display: block;

    width: 100%;
    height: 270px;

    overflow: hidden;

    background: #dde7ed;

    color: inherit;
    text-decoration: none !important;
}

.zfi-success-media > img,
.zfi-success-media > video {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;
    object-position: center;

    transition:
        transform .7s
        cubic-bezier(.2, .7, .2, 1);
}

.zfi-success-card:hover
.zfi-success-media > img,

.zfi-success-card:hover
.zfi-success-media > video {
    transform: scale(1.06);
}

.zfi-success-media-gradient {
    position: absolute;
    inset: 0;

    background:
        linear-gradient(
            180deg,
            rgba(1, 27, 50, .03) 25%,
            rgba(1, 35, 65, .13) 50%,
            rgba(1, 35, 65, .88) 100%
        );

    pointer-events: none;
}

.zfi-success-type {
    position: absolute;
    top: 16px;
    left: 16px;

    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 13px;

    border:
        1px solid
        rgba(255,255,255,.3);

    border-radius: 50px;

    background:
        rgba(5, 82, 150, .88);

    color: #ffffff;

    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 600;
}

.zfi-success-type i {
    color:
        var(--success-green);
}

.zfi-success-media-button {
    position: absolute;
    top: 50%;
    left: 50%;

    transform:
        translate(-50%, -50%);

    pointer-events: none;
}

.zfi-success-media-button > span {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 66px;
    height: 66px;

    border:
        1px solid
        rgba(255,255,255,.55);

    border-radius: 50%;

    background:
        rgba(255,255,255,.92);

    color:
        var(--success-blue);

    font-size: 20px;

    box-shadow:
        0 16px 36px
        rgba(0,0,0,.22);
}

.zfi-success-media-name {
    position: absolute;
    right: 20px;
    bottom: 18px;
    left: 20px;

    display: flex;
    flex-direction: column;
}

.zfi-success-media-name small {
    margin-bottom: 2px;

    color:
        var(--success-green);

    font-family: "Poppins", sans-serif;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.zfi-success-media-name strong {
    color: #ffffff;

    font-family: "Poppins", sans-serif;
    font-size: 17px;
    font-weight: 600;
}


/* =========================================================
   CARD BODY
========================================================= */

.zfi-success-card-body {
    padding: 24px 24px 22px;
}

.zfi-success-profile {
    display: flex;
    align-items: center;
    gap: 12px;

    margin-bottom: 20px;
    padding-bottom: 18px;

    border-bottom:
        1px solid #edf1f4;
}

.zfi-success-avatar {
    flex: 0 0 48px;

    width: 48px;
    height: 48px;

    overflow: hidden;
    padding: 3px;

    border:
        2px solid
        rgba(130,178,149,.5);

    border-radius: 50%;

    background: #ffffff;
}

.zfi-success-avatar img {
    width: 100%;
    height: 100%;

    border-radius: 50%;

    object-fit: cover;
}

.zfi-success-avatar-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    height: 100%;

    border-radius: 50%;

    background: #eef4f7;
    color: var(--success-blue);
}

.zfi-success-profile-info {
    min-width: 0;
}

.zfi-success-profile-info h4 {
    margin: 0 0 3px;

    color: var(--success-dark);

    font-family: "Poppins", sans-serif;
    font-size: 14px;
    font-weight: 600;
}

.zfi-success-profile-info span {
    display: block;

    overflow: hidden;

    color: #83909b;

    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 500;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.zfi-success-story-title {
    min-height: 57px;
    margin: 0 0 13px;

    color: var(--success-dark);

    font-family: "Poppins", sans-serif;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.65;
}

.zfi-success-description {
    display: -webkit-box;

    min-height: 72px;
    margin: 0 0 20px;

    overflow: hidden;

    color: var(--success-text);

    font-family: "Poppins", sans-serif;
    font-size: 12px;
    line-height: 1.75;

    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
}

.zfi-success-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding-top: 17px;

    border-top:
        1px solid #edf1f4;
}

.zfi-success-read-story {
    display: inline-flex;
    align-items: center;
    gap: 10px;

    color:
        var(--success-blue) !important;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 700;

    text-decoration: none !important;
    text-transform: uppercase;

    letter-spacing: .4px;
}

.zfi-success-read-story i {
    transition:
        transform .3s ease;
}

.zfi-success-read-story:hover i {
    transform:
        translateX(5px);
}

.zfi-success-quote-icon {
    color:
        rgba(130,178,149,.45);

    font-size: 21px;
}


/* =========================================================
   BOTTOM CTA
========================================================= */

.zfi-success-bottom {
    position: relative;

    display: flex;
    align-items: center;
    gap: 18px;

    margin-top: 55px;
    padding: 25px 28px;

    overflow: hidden;

    border:
        1px solid
        rgba(5,82,150,.12);

    border-radius: 22px;

    background: #ffffff;

    box-shadow:
        0 16px 45px
        rgba(25,60,85,.07);
}

.zfi-success-bottom::before {
    position: absolute;
    top: 0;
    left: 0;

    width: 5px;
    height: 100%;

    background:
        linear-gradient(
            180deg,
            var(--success-green),
            var(--success-blue)
        );

    content: "";
}

.zfi-success-bottom-icon {
    display: flex;
    flex: 0 0 58px;
    align-items: center;
    justify-content: center;

    width: 58px;
    height: 58px;

    border-radius: 17px;

    background:
        rgba(130,178,149,.16);

    color:
        var(--success-blue);

    font-size: 23px;
}

.zfi-success-bottom-content {
    flex: 1;
}

.zfi-success-bottom-content span {
    display: block;

    margin-bottom: 4px;

    color:
        var(--success-green);

    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.zfi-success-bottom-content h3 {
    margin: 0;

    color:
        var(--success-dark);

    font-family: "Poppins", sans-serif;
    font-size: 16px;
    font-weight: 600;
}

.zfi-success-bottom-button {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    gap: 10px;

    padding: 13px 20px;

    border-radius: 50px;

    background:
        var(--success-blue);

    color:
        #ffffff !important;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;

    text-decoration:
        none !important;

    transition:
        background .3s ease,
        transform .3s ease,
        box-shadow .3s ease;
}

.zfi-success-bottom-button:hover {
    background:
        var(--success-blue-dark);

    box-shadow:
        0 12px 25px
        rgba(5,82,150,.20);

    transform:
        translateY(-2px);
}


/* =========================================================
   EMPTY STATE
========================================================= */

.zfi-success-empty {
    max-width: 640px;
    margin: 20px auto 0;
    padding: 40px 24px;

    border: 1px solid #e0e8ee;
    border-radius: 22px;

    background: #ffffff;

    box-shadow:
        0 14px 45px
        rgba(23, 58, 84, .07);
}

.zfi-success-empty > i {
    margin-bottom: 15px;

    color:
        var(--success-green);

    font-size: 42px;
}

.zfi-success-empty h3 {
    margin: 0 0 8px;

    color:
        var(--success-dark);

    font-family: "Poppins", sans-serif;
    font-size: 19px;
    font-weight: 600;
}

.zfi-success-empty p {
    margin: 0;

    color:
        var(--success-text);

    font-family: "Poppins", sans-serif;
    font-size: 12px;
    line-height: 1.8;
}

.zfi-success-media-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    height: 100%;

    background: #eaf0f4;

    color:
        var(--success-blue);

    font-size: 72px;
}


/* =========================================================
   STORY DETAIL PAGE
========================================================= */

.zfi-story-detail-section {
    position: relative;
    overflow: hidden;

    padding: 90px 0;

    background:
        linear-gradient(
            180deg,
            #ffffff 0%,
            #f7fafc 48%,
            #eef5f8 100%
        );
}

.zfi-story-breadcrumb {
    margin-bottom: 28px;

    color: #7a8994;

    font-family: "Poppins", sans-serif;
    font-size: 12px;
}

.zfi-story-breadcrumb a {
    color: #055296;
    text-decoration: none;
}

.zfi-story-breadcrumb span {
    margin: 0 8px;
    color: #95a2ac;
}

.zfi-story-detail-card {
    overflow: hidden;

    border: 1px solid #e0e8ee;
    border-radius: 28px;

    background: #ffffff;

    box-shadow:
        0 20px 60px
        rgba(23, 58, 84, .10);
}

.zfi-story-detail-media {
    width: 100%;
    background: #dfe8ed;
}

.zfi-story-detail-media img,
.zfi-story-detail-media video {
    display: block;

    width: 100%;
    max-height: 650px;

    object-fit: cover;
}

.zfi-story-detail-content {
    padding: 42px;
}

.zfi-story-detail-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    margin-bottom: 18px;
    padding: 8px 14px;

    border-radius: 50px;

    background:
        rgba(130, 178, 149, .16);

    color: #055296;

    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.zfi-story-detail-title {
    margin: 0 0 20px;

    color: #21384b;

    font-family: "Poppins", sans-serif;
    font-size: clamp(30px, 4vw, 48px);
    font-weight: 700;
    line-height: 1.25;
}

.zfi-story-detail-summary {
    margin-bottom: 28px;

    color: #5f6f7c;

    font-family: "Poppins", sans-serif;
    font-size: 16px;
    line-height: 1.9;
}

.zfi-story-person {
    display: flex;
    align-items: center;
    gap: 14px;

    margin-bottom: 30px;
    padding: 18px;

    border: 1px solid #edf1f4;
    border-radius: 18px;

    background: #f9fbfc;
}

.zfi-story-person-avatar {
    width: 58px;
    height: 58px;

    overflow: hidden;

    border:
        3px solid
        rgba(130, 178, 149, .45);

    border-radius: 50%;

    background: #ffffff;
}

.zfi-story-person-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.zfi-story-person h4 {
    margin: 0 0 4px;

    color: #21384b;

    font-family: "Poppins", sans-serif;
    font-size: 16px;
    font-weight: 700;
}

.zfi-story-person p {
    margin: 0;

    color: #7c8993;

    font-family: "Poppins", sans-serif;
    font-size: 12px;
}

.zfi-story-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;

    margin-bottom: 30px;
}

.zfi-story-meta span {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 12px;

    border: 1px solid #e2e9ee;
    border-radius: 50px;

    background: #ffffff;

    color: #637481;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
}

.zfi-story-body {
    color: #485b69;

    font-family: "Poppins", sans-serif;
    font-size: 15px;
    line-height: 2;
}

.zfi-story-quote {
    position: relative;

    margin: 34px 0;
    padding: 25px 28px 25px 58px;

    border-left:
        4px solid #82B295;

    border-radius:
        0 18px 18px 0;

    background: #f3f8f5;

    color: #294b60;

    font-family: "Poppins", sans-serif;
    font-size: 17px;
    font-style: italic;
    line-height: 1.8;
}

.zfi-story-quote i {
    position: absolute;
    top: 27px;
    left: 24px;

    color: #82B295;
}

.zfi-story-links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;

    margin-top: 32px;
}

.zfi-story-links a {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 11px 17px;

    border-radius: 50px;

    background: #055296;

    color: #ffffff !important;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 600;

    text-decoration:
        none !important;
}

.zfi-related-header {
    margin: 70px 0 30px;
    text-align: center;
}

.zfi-related-header span {
    display: block;

    margin-bottom: 7px;

    color: #82B295;

    font-family: "Poppins", sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.zfi-related-header h2 {
    margin: 0;

    color: #21384b;

    font-family: "Poppins", sans-serif;
    font-size: 30px;
    font-weight: 700;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 991px) {

    .zfi-success-section {
        padding: 80px 0;
    }

    .zfi-success-media {
        height: 255px;
    }

    .zfi-success-bottom {
        flex-wrap: wrap;
    }
}


@media (max-width: 767px) {

    .zfi-success-section {
        padding: 65px 0;
    }

    .zfi-success-header h2 {
        font-size: 30px;
    }

    .zfi-success-header p {
        font-size: 13px;
    }

    .zfi-success-media {
        height: 245px;
    }

    .zfi-success-card-body {
        padding: 21px 20px;
    }

    .zfi-success-story-title,
    .zfi-success-description {
        min-height: auto;
    }

    .zfi-success-bottom {
        flex-direction: column;
        align-items: flex-start;
        padding: 23px;
    }

    .zfi-success-bottom-button {
        width: 100%;
        justify-content: center;
    }

    .zfi-story-detail-section {
        padding: 60px 0;
    }

    .zfi-story-detail-content {
        padding: 25px 20px;
    }

    .zfi-story-detail-title {
        font-size: 28px;
    }
}

</style>
