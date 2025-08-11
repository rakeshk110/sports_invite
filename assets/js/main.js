function copyLink() {
  var input = document.getElementById("inviteLink");
  input.select();
  input.setSelectionRange(0, 99999);
  document.execCommand("copy");
  alert("Invite link copied!");
}
