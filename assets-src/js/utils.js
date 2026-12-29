const escapeHTML = function (value) {
    const lt = /</g, 
    gt = />/g, 
    ap = /'/g, 
    ic = /"/g;
    return String(value).replace(lt, "&lt;").replace(gt, "&gt;").replace(ap, "&#39;").replace(ic, "&#34;");
}