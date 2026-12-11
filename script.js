
const portalButtons = document.querySelectorAll(".portal-button");

portalButtons.forEach((button) => {
  button.addEventListener("click", () => {
    const portal = button.dataset.portal;

    alert(
      `${portal} Portal\n\nThis is a preview. The actual portal will be developed in a later stage.`
    );
  });
});
