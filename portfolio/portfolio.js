document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("currentYear").textContent = new Date().getFullYear();
    setupSecretEntrance();
    loadPortfolioData();
});

function setupSecretEntrance() {
    const catEntrance = document.getElementById("catEntrance");
    const cmsEntrance = document.getElementById("contactName");
    let clickCount = 0;

    cmsEntrance.addEventListener("click", (event) => {
        if (cmsEntrance.getAttribute("aria-disabled") === "true") {
            event.preventDefault();
        }
    });

    catEntrance.addEventListener("click", () => {
        if (clickCount >= 7) return;

        clickCount += 1;
        if (clickCount === 7) {
            cmsEntrance.removeAttribute("aria-disabled");
            cmsEntrance.removeAttribute("tabindex");
        }
    });
}

const escapeHtml = (value) => String(value ?? "").replace(/[&<>"']/g, (char) => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
}[char]));
const resolveAsset = (value) => String(value || "").replace(/^\/images\//, "images/");
const isSafeUrl = (value) => {
    const trimmed = String(value || "").trim();
    return trimmed !== "" && !/^\s*(javascript|data|vbscript):/i.test(trimmed);
};

function loadPortfolioData() {
    fetch("../api/portfolio_api.php")
        .then((response) => response.json())
        .then((data) => {
            if (data.status !== "success") throw new Error(data.message || "Unable to load portfolio");
            renderPersonalInfo(data.personal);
            renderContacts(Array.isArray(data.contacts) ? data.contacts : []);
            renderSkills(data.skills);
            renderProjects(data.projects);
        })
        .catch((error) => console.error("Error fetching portfolio data:", error));
}

function renderPersonalInfo(personal) {
    if (!personal) return;
    document.getElementById("personalName").textContent = personal.name;
    document.getElementById("contactName").textContent = personal.contact_heading || "Let's build something.";
    document.getElementById("personalTagline").textContent = `"${personal.tagline}"`;
    document.getElementById("personalSchool").textContent = personal.school;
    document.getElementById("personalCourse").textContent = personal.course;
    if (personal.photo_url) document.getElementById("personalPhoto").src = resolveAsset(personal.photo_url);
}

function renderContacts(contacts) {
    const container = document.getElementById("contactLinks");
    if (!container) return;

    container.innerHTML = (contacts || []).map((contact) => {
        const name = `<span class="contact-item-name">${escapeHtml(contact.name)}</span>`;
        const desc = contact.description
            ? `<span class="contact-item-desc">${escapeHtml(contact.description)}</span>`
            : "";
        if (isSafeUrl(contact.url)) {
            const url = String(contact.url).trim();
            const externalAttrs = /^https?:/i.test(url) ? ' target="_blank" rel="noopener"' : "";
            return `<a class="contact-item" href="${escapeHtml(url)}"${externalAttrs}>${name}${desc}</a>`;
        }
        return `<div class="contact-item">${name}${desc}</div>`;
    }).join("");
}

function renderSkills(skillsData) {
    const container = document.getElementById("skillsContainer");
    container.innerHTML = Object.entries(skillsData).map(([category, skills]) => `
        <div class="skill-card"><h4>${escapeHtml(category)}</h4><div class="skill-list">
            ${skills.map((skill) => `<div class="skill-item"><div class="skill-label"><span>${escapeHtml(skill.name)}</span><span>LVL ${String(skill.level).padStart(2, "0")}</span></div><div class="skill-pips">${Array.from({length: 10}, (_, index) => `<i class="${index < skill.level ? "active" : ""}"></i>`).join("")}</div></div>`).join("")}
        </div></div>`).join("") + '<div class="scroll-spacer"></div>';
}

function renderProjects(projectsData) {
    document.getElementById("projectsContainer").innerHTML = projectsData.map((project) => {
        const hasLink = isSafeUrl(project.link);
        const link = hasLink ? String(project.link).trim() : "";
        const imageFrame = project.image_url
            ? `<span class="project-image-frame"><img src="${escapeHtml(resolveAsset(project.image_url))}" alt="${escapeHtml(project.title)} screenshot"></span>`
            : "";
        return `
        <article class="project-row">
            <div class="project-date"><strong>${escapeHtml(project.year)}</strong><span>Started ${escapeHtml(project.start_month)}</span></div>
            <div class="project-body"><i class="timeline-dot"></i><h3>${hasLink ? `<a href="${escapeHtml(link)}" target="_blank" rel="noopener">${escapeHtml(project.title)}</a>` : escapeHtml(project.title)}</h3>
            <p>${escapeHtml(project.description)}</p>
            ${project.image_url ? (hasLink
                ? `<a class="project-image" href="${escapeHtml(link)}" target="_blank" rel="noopener">${imageFrame}<span class="project-image-badge" aria-hidden="true">Visit &nearr;</span></a>`
                : `<div class="project-image">${imageFrame}</div>`) : ""}
            <div class="tags">${project.tags.map((tag) => `<span>${escapeHtml(tag)}</span>`).join("")}</div></div>
        </article>`;
    }).join("");
}
