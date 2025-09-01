
document.addEventListener("DOMContentLoaded", function () {

    const popup = document.getElementById("cookie-popup");
	if (!popup) {
		return;
	}

    // if (document.cookie.indexOf("cookie_consent") === -1) {
    //     const popup = document.getElementById("cookie-popup");
    //     popup.classList.add(ccc_settings.position || "bottom");
    //     popup.style.background = ccc_settings.background_color || "#fff";
    //     popup.style.color = ccc_settings.text_color || "#000";
    //     popup.style.display = "block";
    //     popup.style.fontFamily = ccc_settings.font_family || "Arial, sans-serif";
    //     popup.style.fontSize = ccc_settings.font_size || "16px";
    // }

    document.getElementById("accept-cookie").addEventListener("click", function () {
        document.cookie = "cookie_consent=accepted; max-age=" + 60 * 60 * 24 * 7 + "; path=/";
        document.getElementById("cookie-popup").style.display = "none";
    });
});
