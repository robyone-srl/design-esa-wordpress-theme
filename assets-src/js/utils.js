const escapeHTML = function (value) {
    const lt = /</g, 
    gt = />/g, 
    ap = /'/g, 
    ic = /"/g;
    return String(value).replace(lt, "&lt;").replace(gt, "&gt;").replace(ap, "&#39;").replace(ic, "&#34;");
}

/* internal captcha: finds the number that solves the challenge signed by the site, see inc/captcha.php */
const solveCaptcha = async () => {
    const response = await fetch(`${window.wpRestApi}wp/v2/captcha/`, { cache: "no-store" });
    if (!response.ok) throw new Error("HTTP error " + response.status);
    const { sfida, bit } = await response.json();
    const encoder = new TextEncoder();
    for (let n = 0; ; n++) {
        const solution = `${sfida}.${n}`;
        // crypto.subtle is available only over https or on localhost
        const hash = await crypto.subtle.digest("SHA-256", encoder.encode(solution));
        if (new DataView(hash).getUint32(0) >>> (32 - bit) === 0) return solution;
    }
};
