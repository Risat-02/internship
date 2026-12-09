const myModal = document.getElementById("myModal");
const myInput = document.getElementById("myInput");

myModal.addEventListener("shown.bs.modal", () => {
  myInput.focus();
});

function checkResult() {
  const name = document.getElementById("inputname").value;
  const bangla = parseInt(document.getElementById("inputscorebangla").value);
  const english = parseFloat(
    document.getElementById("inputscoreenglish").value,
  );
  const math = parseFloat(document.getElementById("inputscoremath").value);
  const science = parseFloat(
    document.getElementById("inputscorescience").value,
  );
  const ict = parseFloat(document.getElementById("inputscoreict").value);
  // input validation
  const valid_bangla = bangla > 100;
  const valid_english = english > 100;
  const valid_math = math > 100;
  const valid_science = science > 100;
  const valid_ict = ict > 100;
  const total = bangla + english + math + science + ict;
  const avg = total / 5;
  let grade;
  if (!name.trim()) {
    window.alert("Please input correctly");
  }
  switch (true) {
    case valid_bangla:
      window.alert("Input input in Bangla");
      break;
    case valid_english:
      window.alert("Input input in English");
      break;
    case valid_math:
      window.alert("Input input in Math");
      break;
    case valid_science:
      window.alert("Input input in Science");
      break;
    case valid_ict:
      window.alert("Invalid input in ICT");
      break;
  }

  // pass logics
  const pass_bangla = bangla >= 33;
  const pass_english = bangla >= 33;
  const pass_math = bangla >= 33;
  const pass_science = bangla >= 33;
  const pass_ict = bangla >= 33;
  let fail = false;
  if (pass_bangla && pass_english && pass_math && pass_ict && pass_science) {
    console.log("You have passed");
  } else {
    console.log("You have failed");
    fail = true;
  }
  if (!fail) {
    switch (true) {
      case avg >= 80:
        grade = "A+";
        break;
      case avg >= 70:
        grade = "A";
        break;
      case avg >= 60:
        grade = "A-";
        break;
      case avg >= 50:
        grade = "B";
        break;
      case avg >= 40:
        grade = "C";
        break;
      case avg >= 33:
        grade = "D";
        break;
      default:
        grade = "F";
    }
    console.log(grade);
  }
  let output_name = document.getElementById("oname");
  let output_marks = document.getElementById("otmarks");
  let output_avg = document.getElementById("oavg");
  let output_grade = document.getElementById("ofinalgrade");
  let output_status = document.getElementById("ostatus");

  output_name.textContent = name;
  output_marks.textContent = total;
  output_avg.textContent = avg;
  output_grade.textContent = grade;
  output_status.textContent = fail;
}
