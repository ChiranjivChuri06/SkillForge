fetch("get_stats.php")
  .then(res => res.json())
  .then(data => {

    if(data.error){
      console.log("Not logged in");
      return;
    }

    document.getElementById("timeSpent").innerText =
      data.timeSpent + " hrs";

    document.getElementById("timeLeft").innerText =
      data.timeLeft + " hrs";

    console.log("Skill Forge Profile Loaded ✅");
  });
