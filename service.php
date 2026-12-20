<section id="services" class="services">

    <div class="section-title">
        <h2>Our Services</h2>
        <p>Smart solutions for better farming</p>
    </div>

    <div class="service-container">

        <div class="service-card">
            <div class="service-icon">🌱</div>
            <h3>Crop Recommendation</h3>
            <p>
                Get suitable crop suggestions based on
                soil type and season.
            </p>
            <button onclick="showDetails('crop')">View Details</button>
        </div>

        <div class="service-card">
            <div class="service-icon">🌤️</div>
            <h3>Weather Information</h3>
            <p>
                Get weather updates to make better
                farming decisions.
            </p>
            <button onclick="showDetails('weather')">View Details</button>
        </div>

        <div class="service-card">
            <div class="service-icon">🧪</div>
            <h3>Fertilizer Suggestion</h3>
            <p>
                Find suitable fertilizers for better
                crop growth.
            </p>
            <button onclick="showDetails('fertilizer')">View Details</button>
        </div>

        <div class="service-card">
            <div class="service-icon">📅</div>
            <h3>Crop Calendar</h3>
            <p>
                Plan farming activities according
                to the season.
            </p>
            <button onclick="showDetails('calendar')">View Details</button>
        </div>

        <div class="service-card">
            <div class="service-icon">📊</div>
            <h3>Market Analysis</h3>
            <p>
                Check market information and make
                better selling decisions.
            </p>
            <button onclick="showDetails('market')">View Details</button>
        </div>

        <div class="service-card">
            <div class="service-icon">🏛️</div>
            <h3>Government Schemes</h3>
            <p>
                Explore useful agricultural government
                schemes and benefits.
            </p>
            <button onclick="showDetails('schemes')">View Details</button>
        </div>

    </div>

    <!-- DETAILS -->
    <div id="detailsBox" class="details-box">

        <h2 id="detailsTitle"></h2>

        <p id="detailsText"></p>

        <button onclick="closeDetails()">Close</button>

    </div>

</section>


<style>

.services {
    padding: 70px 8%;
    background: #a2ebb2;
}

.section-title {
    text-align: center;
    margin-bottom: 40px;
}

.section-title h2 {
    font-size: 34px;
    color: #245c3a;
}

.section-title p {
    color: #66756b;
    margin-top: 8px;
}

.service-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.service-card {
    background: white;
    padding: 30px 22px;
    text-align: center;
    border-radius: 18px;
    border: 1px solid #d8e8dc;
    box-shadow: 0 8px 20px rgba(70,100,80,0.15);
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 30px rgba(50,90,60,0.20);
}

.service-icon {
    font-size: 40px;
    margin-bottom: 15px;
}

.service-card h3 {
    color: #285d3d;
    margin-bottom: 12px;
}

.service-card p {
    color: #68756c;
    line-height: 1.6;
    font-size: 14px;
}

.service-card button,
.details-box button {
    margin-top: 18px;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    background: #3f9b68;
    color: white;
    cursor: pointer;
}

.service-card button:hover,
.details-box button:hover {
    background: #267a4c;
}


/* DETAILS BOX */

.details-box {
    display: none;
    max-width: 850px;
    margin: 40px auto 0;
    padding: 35px;
    background: white;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(60,90,70,0.18);
}

.details-box h2 {
    color: #245c3a;
    margin-bottom: 15px;
}

.details-box p {
    color: #5f6e64;
    line-height: 1.8;
}


@media(max-width:900px) {

    .service-container {
        grid-template-columns: repeat(2,1fr);
    }

}

@media(max-width:600px) {

    .service-container {
        grid-template-columns: 1fr;
    }

}

</style>


<script>

function showDetails(type) {

    let title = "";
    let text = "";

    if(type == "crop") {

        title = "🌱 Crop Recommendation";

        text = "AgriSmart helps farmers select suitable crops based on soil type and season. This service supports farmers in making better crop selection decisions and improving farming productivity.";
    }

    else if(type == "weather") {

        title = "🌤️ Weather Information";

        text = "Farmers can get weather information such as temperature, humidity, wind speed and weather conditions. This helps them plan farming activities effectively.";
    }

    else if(type == "fertilizer") {

        title = "🧪 Fertilizer Suggestion";

        text = "AgriSmart provides suitable fertilizer suggestions for selected crops. This helps farmers choose appropriate fertilizers for healthy crop growth.";
    }

    else if(type == "calendar") {

        title = "📅 Crop Calendar";

        text = "Crop Calendar helps farmers plan important farming activities according to the crop type and season.";
    }

    else if(type == "market") {

        title = "📊 Market Analysis";

        text = "Market Analysis provides useful agricultural market information and helps farmers make better selling decisions.";
    }

    else if(type == "schemes") {

        title = "🏛️ Government Schemes";

        text = "Farmers can explore agricultural government schemes, subsidies and benefits that can support their farming activities.";
    }

    document.getElementById("detailsTitle").innerHTML = title;
    document.getElementById("detailsText").innerHTML = text;

    document.getElementById("detailsBox").style.display = "block";

    document.getElementById("detailsBox").scrollIntoView({
        behavior: "smooth"
    });
}


function closeDetails() {

    document.getElementById("detailsBox").style.display = "none";

}

</script>