const eventName = "feedback-submit";

const submitRating = () => {
  const ratingFeedback = document.querySelector("#rating-feedback");
  ratingFeedback.innerHTML =
    '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Invio in corso…';
  //get current url & title
  const urlPieces = [location.protocol, "//", location.host, location.pathname];
  const page = urlPieces.join("");
  let title = document.querySelector("title").innerText;
  if (title?.includes("Risultati della ricerca per"))
    title = "Risultati di ricerca";

  // get answers
  const star =
    document.querySelector('input[name="ratingA"]:checked')?.value || null;
  const radioCheck = star > 3
    ? document.querySelector('input[name="rating1"]:checked')
    : document.querySelector('input[name="rating2"]:checked');
  const radioBox = radioCheck ? radioCheck.parentElement : null;
  const radioResponse = radioBox?.querySelector("label")?.innerHTML || null;
  const freeText =
    document.querySelector("#formGroupExampleInputWithHelp")?.value || null;

  const payload = {
    title: escapeHTML(title),
    star: escapeHTML(star),
    radioResponse: escapeHTML(radioResponse),
    freeText: escapeHTML(freeText),
    page: escapeHTML(page),
  };

  // modificare l'url se si vuole integrare con un servizio esterno
  solveCaptcha()
    .then((captcha) =>
      fetch(data_rating.ajaxurl, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
          "Cache-Control": "no-cache",
        },
        body: new URLSearchParams({
          action: "save_rating",
          nonce: data_rating.nonce,
          captcha,
          ...payload,
        }),
      })
    )
    .then((response) => {
      if (!response.ok) throw new Error("HTTP error " + response.status);
      return response.json();
    })
    .then((data) => {
      if (!data.success) throw new Error(data.error?.message);
      ratingFeedback.innerHTML =
        "Grazie, il tuo parere ci aiuterà a migliorare il servizio!";
    })
    .catch((err) => {
      ratingFeedback.innerHTML = "Ops, qualcosa è andato storto.";
    });
};

document.addEventListener(eventName, () => submitRating());
