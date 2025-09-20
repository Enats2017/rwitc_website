if("serviceWorker" in navigator) {
	navigator.serviceWorker.register("/rwitc_web/sw.js").then(registration => {
		console.log("SW Registered");
		console.log(registration);
	}).catch(error => {
		console.log("SW registration Failed");
		console.log(error);
	});
}