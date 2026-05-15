<template>
    <div class="row title">
        <div class="col-12">
            <a href="/clients" class="mb-3">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                >
                    <path
                        d="M20 12H4M4 12L10 6M4 12L10 18"
                        stroke="white"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                Retour
            </a>
            <nav>
                <ul class="px-0 mb-0">
                    <li class="">
                        <a href="/clients">Liste des clients</a>
                    </li>
                    <li class="">
                        <a href="">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                            >
                                <path
                                    d="M9.29 6.70978C9.1973 6.80229 9.12375 6.91218 9.07357 7.03315C9.02339 7.15413 8.99756 7.28381 8.99756 7.41478C8.99756 7.54575 9.02339 7.67543 9.07357 7.7964C9.12375 7.91738 9.1973 8.02726 9.29 8.11978L13.17 11.9998L9.29 15.8798C9.19742 15.9724 9.12398 16.0823 9.07388 16.2032C9.02377 16.3242 8.99798 16.4538 8.99798 16.5848C8.99798 16.7157 9.02377 16.8454 9.07388 16.9663C9.12398 17.0873 9.19742 17.1972 9.29 17.2898C9.38258 17.3824 9.4925 17.4558 9.61346 17.5059C9.73442 17.556 9.86407 17.5818 9.995 17.5818C10.1259 17.5818 10.2556 17.556 10.3765 17.5059C10.4975 17.4558 10.6074 17.3824 10.7 17.2898L15.29 12.6998C15.3827 12.6073 15.4563 12.4974 15.5064 12.3764C15.5566 12.2554 15.5824 12.1257 15.5824 11.9948C15.5824 11.8638 15.5566 11.7341 15.5064 11.6132C15.4563 11.4922 15.3827 11.3823 15.29 11.2898L10.7 6.69978C10.32 6.31978 9.68 6.31978 9.29 6.70978Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                    </li>
                    <li class="active" aria-current="page">
                        <a href="">Ajouter un client</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <div class="row formulaire mt-5">
        <div class="col-12 mb-4">
            <label for="" class="form-label mt-2">Nom du client</label>
            <input
                type="text"
                class="form-control"
                v-model="name"
                placeholder="Nom du client"
                :class="{ 'is-invalid': errors.name }"
            />
        </div>
        <div class="alert-text-white mb-2" v-if="errors.name">
            {{ errors.name[0] }} <i class="bi bi-exclamation-circle"></i>
        </div>
        <div class="col-12 mb-4">
            <label for="" class="form-label">Description</label>
            <textarea
                name=""
                rows="3"
                id=""
                v-model="description"
                :class="{ 'is-invalid': errors.description }"
                class="form-control mt-2"
                placeholder="Description"
            ></textarea>
        </div>
        <div class="alert-text-white mb-2" v-if="errors.description">
            {{ errors.description[0] }} <i class="bi bi-exclamation-circle"></i>
        </div>
        <div class="col-12 mb-4">
            <label for="" class="form-label">Réseaux sociaux</label>
            <div class="sociaux mt-2">
                <div class="social mb-3">
                    <img src="/assets/img/tiktok.svg" alt="" />
                    <a href="/tiktok/auth" class="btn btn-primary"
                        >Connecter</a
                    >
                </div>
                <div class="social mb-3">
                    <img src="/assets/img/facebook.svg" alt="" />
                    <img
                        src="/assets/img/instagram2.svg"
                        alt=""
                    />
                    <a @click="loginWithFacebook()" class="btn btn-primary"
                        >Connecter</a
                    >
                </div>

                <div class="social mb-3">
                    <img src="/assets/img/linkedin.svg" alt="" />
                    <a
                        href="/linkedin/auth"
                        class="btn btn-primary"
                        >Connecter</a
                    >
                </div>
            </div>
        </div>
        <div
            class="d-flex justify-content-center align-items-center m-3"
            v-if="loading_accounts"
        >
            <div
                class="spinner-border"
                role="status"
                style="height: 4rem; width: 4rem"
            ></div>
        </div>
        <div v-if="show_alert">
            <p class="alert-text-white">
                {{ alert_message }}
                <i
                    class="bi bi-exclamation-circle"
                    v-if="alert_class == 'danger'"
                ></i>
                <i
                    class="bi bi-check-circle"
                    v-if="alert_class == 'success'"
                ></i>
            </p>
        </div>
        <!-- container comptes linkedin -->
        <div v-if="show_accounts_link" class="p-4">
            <div class="pages-list-container mt-4 mb-4">
                <h4 class="section-title">📄 Liste des Pages</h4>

                <div class="grid-container">
                    <div
                        class="account-card"
                        v-for="page in linkedin_pages_list"
                        :key="page.id"
                    >
                        <div class="card-header">
                            <span class="card-title">{{ page.name }}</span>
                            <input
                                type="checkbox"
                                class="checkbox"
                                @change="
                                    handleCheckBoxClick(
                                        $event,
                                        'linkedin_page',
                                        page
                                    )
                                "
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="pages-list-container mt-4 mb-4">
                <h4 class="section-title">👤 Liste des Profils</h4>

                <div class="grid-container">
                    <div
                        class="account-card"
                        v-for="profile in linkedin_profiles_list"
                        :key="profile.id"
                    >
                        <div class="card-header">
                            <span class="card-title">
                                {{ profile.first_name }} {{ profile.last_name }}
                            </span>
                            <input
                                type="checkbox"
                                class="checkbox"
                                @change="
                                    handleCheckBoxClick(
                                        $event,
                                        'linkedin_profile',
                                        profile
                                    )
                                "
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center">
                <button
                    class="btn btn-primary"
                    @click="linkAccounts('linkedin')"
                >
                    Associer
                </button>
            </div>
        </div>
        <!-- container comptes Meta -->
        <div v-if="show_accounts_fb" class="p-4">
            <div class="pages-list-container mt-4 mb-4">
                <h4 class="section-title">📄 Liste des Pages Facebook</h4>

                <div class="grid-container">
                    <div
                        class="account-card"
                        v-for="page in facebook_pages_list"
                        :key="page.id"
                    >
                        <div class="card-header">
                            <span class="card-title">{{ page.name }}</span>
                            <input
                                type="checkbox"
                                class="checkbox"
                                @change="
                                    handleCheckBoxClick(
                                        $event,
                                        'page_facebook',
                                        page
                                    )
                                "
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="pages-list-container mt-4 mb-4">
                <h4 class="section-title">📄 Liste des Pages Instagram</h4>

                <div class="grid-container">
                    <div
                        class="account-card"
                        v-for="page in instagram_pages_list"
                        :key="page.id"
                    >
                        <div class="card-header">
                            <span class="card-title">{{ page.username }}</span>
                            <input
                                type="checkbox"
                                class="checkbox"
                                @change="
                                    handleCheckBoxClick(
                                        $event,
                                        'page_instagram',
                                        page
                                    )
                                "
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center">
                <button class="btn btn-primary" @click="linkAccounts('meta')">
                    Associer
                </button>
            </div>
        </div>
        <div class="col-12 btns d-flex justify-content-end gap-2 mt-3">
            <button class="btn btn-secondary" @click="cancelUser()">
                Annuler
            </button>
            <button class="btn btn-primary" @click="saveUser()">Ajouter</button>
        </div>
    </div>
</template>
<script>
import axios from "axios";
export default {
    data() {
        return {
            name: "",
            description: "",
            tiktok_session_accounts: [],
            facebook_session_pages: [],
            instagram_session_pages: [],
            linkedin_session_pages: [],
            linkedin_session_profiles: [],
            linkedin_pages_list: [],
            linkedin_profiles_list: [],
            facebook_pages_list: [],
            instagram_pages_list: [],
            linkedin_access_token: null,
            linkedin_expiration: null,
           
            tiktok_access_token: null,
            tiktok_expires_in: null,
            tiktok_refresh_token: null,
            tiktok_refresh_expires: null,
            tiktok_scopes: null,
            tiktok_openid: null,
            alert_message: "",
            alert_class: "",
            show_accounts_link: false,
            show_accounts_fb: false,
            loading_accounts: false,
            show_alert: false,
            code: 0,
            scopes: null,
            errors: {},
            FB: null,
        };
    },
    watch: {
        name(newName) {
            sessionStorage.setItem("name", newName);
        },
        description(newDesc) {
            sessionStorage.setItem("description", newDesc);
        },
    },
    mounted() {
        this.loadFacebookSDK();
        this.loadUser();
        let urlParams = new URLSearchParams(window.location.search);
        this.code = urlParams.get("code");
        this.scopes = urlParams.get("scopes");
        if (this.code != null && this.scopes == null) {
            this.loading_accounts = true;
            this.getLinkedinToken(this.code).then((data) => {
                this.show_accounts_link = true;
                this.loading_accounts = false;
                if (data.code == 1) {
                    this.resetLinkedIn();
                    this.linkedin_access_token = data.access_token;
                    this.linkedin_expiration = data.expiration;
                    if (typeof data.account == "object") {
                        this.linkedin_profiles_list.push(data.account);
                    }

                    if (typeof data.pages == "object") {
                        console.log(data.pages);
                        this.linkedin_pages_list = data.pages;
                    }
                    this.show_alert = true;
                    this.alert_class = "success";
                    this.alert_message =
                        "Connexion avec succès choisissez vos comptes";
                } else {
                    this.show_alert = true;
                    this.alert_class = "danger";
                    this.alert_message =
                        "Une erreur est survenue.Ressayez plus tard!";
                }
            });

            const newUrl = window.location.origin + window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
        }
        if (this.code != null && this.scopes != null) {
            this.loading_accounts = true;
            this.getTiktokToken(this.code).then((data) => {
                this.loading_accounts = false;
                //remove old values
                this.resetTiktok();
                //set new ones
                this.tiktok_access_token = data.access_token;
                this.tiktok_refresh_token = data.refresh_token;
                this.tiktok_expires_in = data.expires_in;
                this.tiktok_refresh_expires = data.refresh_expires_in;
                this.tiktok_scopes = data.scope;
                this.tiktok_openid = data.open_id;
                let account = {
                    access_token: this.tiktok_access_token,
                    refresh_token: this.tiktok_refresh_token,
                    expires_in: this.tiktok_expires_in,
                    refresh_expires_in: this.tiktok_refresh_expires,
                    scope: this.tiktok_scopes,
                    open_id: this.tiktok_openid,
                };
                sessionStorage.setItem(
                    "tiktok_account",
                    JSON.stringify(account)
                );
                this.show_alert = true;
                this.alert_class = "success";
                this.alert_message = "Compte associé avec succès";

                const newUrl =
                    window.location.origin + window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            });
        }
    },
    methods: {
        async getLinkedinToken(code) {
            let formdata = new FormData();
            formdata.append("code", code);
            return await axios
                .post("/api/linked/token", formdata)
                .then((response) => {
                    this.code = null;
                    return response.data;
                });
        },
        async getTiktokToken(code) {
            let formdata = new FormData();
            formdata.append("code", code);
            return await axios
                .post("/api/tiktok/token", formdata)
                .then((response) => {
                    this.code = null;
                    this.scopes = null;
                    return response.data;
                });
        },
        handleCheckBoxClick(event, type, account) {
            const isChecked = event.target.checked; // true or false
            console.log(isChecked);
            if (isChecked == true) {
                this.saveAccountToSession(type, account);
            }
            if (isChecked == false) {
                this.removeAccountFromSession(type, account);
            }
        },
        saveAccountToSession(type, account) {
            if (type === "linkedin_page") {
                const index = this.linkedin_session_pages.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.linkedin_session_pages[index] = account;
                } else {
                    this.linkedin_session_pages.push(account);
                }
            } else if (type === "linkedin_profile") {
                const index = this.linkedin_session_profiles.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.linkedin_session_profiles[index] = account;
                } else {
                    this.linkedin_session_profiles.push(account);
                }
            } else if (type === "page_facebook") {
                const index = this.facebook_session_pages.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.facebook_session_pages[index] = account;
                } else {
                    this.facebook_session_pages.push(account);
                }
            } else if (type === "page_instagram") {
                const index = this.instagram_session_pages.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.instagram_session_pages[index] = account;
                } else {
                    this.instagram_session_pages.push(account);
                }
            }
        },
        removeAccountFromSession(type, account) {
            if (type == "linkedin_page") {
                const index = this.linkedin_session_pages.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.linkedin_session_pages.splice(index, 1);
                }
            }
            if (type == "linkedin_profile") {
                const index = this.linkedin_session_profiles.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.linkedin_session_profiles.splice(index, 1);
                }
            }
            if (type == "page_facebook") {
                const index = this.facebook_session_pages.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.facebook_session_pages.splice(index, 1);
                }
            }
            if (type == "page_instagram") {
                const index = this.instagram_session_pages.findIndex(
                    (p) => p.id === account.id
                );
                if (index != -1) {
                    this.instagram_session_pages.splice(index, 1);
                }
            }
        },
        linkAccounts(type) {
            if (type == "linkedin") {
                sessionStorage.setItem(
                    "linkedin_pages",
                    JSON.stringify(this.linkedin_session_pages)
                );
                sessionStorage.setItem(
                    "linkedin_profiles",
                    JSON.stringify(this.linkedin_session_profiles)
                );
                sessionStorage.setItem(
                    "linkedin_access_token",
                    this.linkedin_access_token
                );
                sessionStorage.setItem(
                    "linkedin_expiration",
                    this.linkedin_expiration
                );
                this.show_alert = true;
                this.alert_class = "success";
                this.alert_message = "Compets associé avec succès";
                this.show_accounts_link = false;
            }
            if (type == "meta") {
                sessionStorage.setItem(
                    "facebook_pages",
                    JSON.stringify(this.facebook_session_pages)
                );
                sessionStorage.setItem(
                    "instagram_pages",
                    JSON.stringify(this.instagram_session_pages)
                );
                
                this.show_alert = true;
                this.alert_class = "success";
                this.alert_message = "Comptes associés avec succès";
                this.show_accounts_fb = false;
            }
        },
        loadUser() {
            let tiktok_account_parsed = null;
            let name = sessionStorage.getItem("name");
            let description = sessionStorage.getItem("description");
            let linkedin_session_pages =
                sessionStorage.getItem("linkedin_pages");
            let linkedin_session_profiles =
                sessionStorage.getItem("linkedin_profiles");
            let linkedin_access_token = sessionStorage.getItem(
                "linkedin_access_token"
            );
            let linkedin_expiration = sessionStorage.getItem(
                "linkedin_expiration"
            );
            let tiktok_account = sessionStorage.getItem("tiktok_account");
           
            
            let facebook_session_pages =
                sessionStorage.getItem("facebook_pages");
            let instagram_session_pages =
                sessionStorage.getItem("instagram_pages");
            
            if (
                facebook_session_pages != "" &&
                facebook_session_pages != null
            ) {
                this.facebook_session_pages = JSON.parse(
                    facebook_session_pages
                );
            }
            if (
                instagram_session_pages != "" &&
                instagram_session_pages != null
            ) {
                this.instagram_session_pages = JSON.parse(
                    instagram_session_pages
                );
            }
            if (name != "" && name != null) {
                this.name = name;
            }

            if (description != "" && description != null) {
                this.description = description;
            }
            if (linkedin_access_token != "" && linkedin_access_token != null) {
                this.linkedin_access_token = linkedin_access_token;
            }
            if (linkedin_expiration != "" && linkedin_expiration != null) {
                this.linkedin_expiration = linkedin_expiration;
            }

            if (
                linkedin_session_pages != "" &&
                linkedin_session_pages != null
            ) {
                this.linkedin_session_pages = JSON.parse(
                    linkedin_session_pages
                );
            }
            if (
                linkedin_session_profiles != "" &&
                linkedin_session_profiles != null
            ) {
                this.linkedin_session_profiles = JSON.parse(
                    linkedin_session_profiles
                );
            }
            if (tiktok_account != "" && tiktok_account != null) {
                tiktok_account_parsed = JSON.parse(tiktok_account);
                if (tiktok_account_parsed.access_token != "") {
                    this.tiktok_access_token =
                        tiktok_account_parsed.access_token;
                }
                if (tiktok_account_parsed.refresh_token != "") {
                    this.tiktok_refresh_token =
                        tiktok_account_parsed.refresh_token;
                }
                if (tiktok_account_parsed.expires_in != "") {
                    this.tiktok_expires_in = tiktok_account_parsed.expires_in;
                }
                if (tiktok_account_parsed.refresh_expires_in != "") {
                    this.tiktok_refresh_expires =
                        tiktok_account_parsed.refresh_expires_in;
                }
                if (tiktok_account_parsed.open_id != "") {
                    this.tiktok_openid = tiktok_account_parsed.open_id;
                }
                if (tiktok_account_parsed.scope != "") {
                    this.tiktok_scopes = tiktok_account_parsed.scope;
                }
            }
        },
        async saveUser() {
            this.errors = {};
            let name = this.name;
            let description = this.description;
            if (name == "" || name == null) {
                this.errors["name"] = ["Veuillez remplir le nom"];
                this.$toast.error("Vérifiez les champs", {
                    autoClose: 2000,
                });
                return;
            }
            if (description == "" || description == null) {
                this.errors["description"] = [
                    "Veuillez remplir la description",
                ];
                this.$toast.error("Vérifiez les champs", {
                    autoClose: 2000,
                });
                return;
            }
            let linkedin_pages = JSON.stringify(this.linkedin_session_pages);
            let linkedin_profiles = JSON.stringify(
                this.linkedin_session_profiles
            );
            let linkedin_access_token = this.linkedin_access_token;
            let linkedin_expiration = this.linkedin_expiration;
            let tiktok_access_token = this.tiktok_access_token;
            let tiktok_refresh_token = this.tiktok_refresh_token;
            let tiktok_expires_in = this.tiktok_expires_in;
            let tiktok_refresh_expires = this.tiktok_refresh_expires;
            let tiktok_scopes = this.tiktok_scopes;
            let tiktok_openid = this.tiktok_openid;
            let facebook_pages = JSON.stringify(this.facebook_session_pages);
            let instagram_pages = JSON.stringify(this.instagram_session_pages);
   
          
            let formdata = new FormData();
            formdata.append("name", name);
            formdata.append("description", description);
            //linkedin
            formdata.append("linkedin_pages", linkedin_pages);
            formdata.append("linkedin_profiles", linkedin_profiles);
            formdata.append("linkedin_access_token", linkedin_access_token);
            formdata.append("linkedin_expiration", linkedin_expiration);
            //tiktok
            formdata.append("tiktok_access_token", tiktok_access_token);
            formdata.append("tiktok_refresh_token", tiktok_refresh_token);
            formdata.append("tiktok_expires_in", tiktok_expires_in);
            formdata.append("tiktok_refresh_expires", tiktok_refresh_expires);
            formdata.append("tiktok_scopes", tiktok_scopes);
            formdata.append("tiktok_openid", tiktok_openid);
            //facebook et instagram
         
            formdata.append("facebook_pages", facebook_pages);
            formdata.append("instagram_pages", instagram_pages);

            await axios
                .post("/api/user/store", formdata)
                .then((response) => {
                    this.$toast.success("Modification appliquée avec succès!", {
                        autoClose: 2000,
                    });
                    this.resetAll();
                    this.show_alert = false;
                    window.location.href = '/clients/'
                })
                .catch((e) => {
                    this.$toast.error("Une erreur est survenue", {
                        autoClose: 2000,
                    });
                    this.show_alert = false;
                });
        },
        resetAll() {
            this.resetUser();
            this.resetTiktok();
            this.resetLinkedIn();
            this.resetMeta();
        },
        resetUser() {
            this.name = "";
            this.description = "";
            sessionStorage.removeItem("name");
            sessionStorage.removeItem("description");
        },
        resetTiktok() {
            this.tiktok_access_token = null;
            this.tiktok_refresh_token = null;
            this.tiktok_expires_in = null;
            this.tiktok_refresh_token = null;
            this.tiktok_scopes = null;
            this.tiktok_openid = null;
            sessionStorage.removeItem("tiktok_account");
        },
        resetLinkedIn() {
            this.linkedin_access_token = null;
            this.linkedin_expiration = null;
            this.linkedin_session_pages = [];
            this.linkedin_session_profiles = [];

            sessionStorage.removeItem("linkedin_pages");
            sessionStorage.removeItem("linkedin_profiles");
            sessionStorage.removeItem("linkedin_access_token");
            sessionStorage.removeItem("linkedin_expiration");
        },
        resetMeta() {
          
           
            this.facebook_session_pages = [];
            this.instagram_session_pages = [];

            sessionStorage.removeItem("facebook_pages");
            sessionStorage.removeItem("instagram_pages");
         
        },
        cancelUser() {
            this.resetAll();
            window.location.href = "/clients";
        },
        loadFacebookSDK() {
            return new Promise((resolve) => {
                // If FB is already loaded, resolve immediately
                if (window.FB) {
                    resolve(window.FB);
                    return;
                }

                // FB async init callback
                window.fbAsyncInit = () => {
                    FB.init({
                        appId: "921077962537836",
                        cookie: true,
                        xfbml: true,
                        version: "v20.0",
                    });
                    console.log("✅ Facebook SDK initialized");
                    resolve(window.FB);
                };

                // Inject script tag if not already present
                (function (d, s, id) {
                    let js,
                        fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) return;
                    js = d.createElement(s);
                    js.id = id;
                    js.src = "https://connect.facebook.net/en_US/sdk.js";
                    fjs.parentNode.insertBefore(js, fjs);
                })(document, "script", "facebook-jssdk");
            });
        },

        // Called by fb:login-button or custom button
        async checkLoginState() {
            // ✅ Wait for FB SDK to load
            const FB = await this.loadFacebookSDK();

            FB.getLoginStatus((response) => {
                console.log("Facebook login status:", response);

                if (response.status === "connected") {
                    const { accessToken, userID } = response.authResponse;
                    this.show_alert = true;
                    this.alert_class = "success";
                    this.alert_message =
                        "Connexion avec succès. Choisissez vos pages facebook et instagram";
                    this.loading_accounts = true;
                    this.fetchPageToken()
                        .then((data) => {
                            this.show_accounts_fb = true;
                            this.loading_accounts = false;
                            this.facebook_pages_list = data;
                        })
                        .catch((err) => {
                            this.loading_accounts = false;
                            console.error("Error fetching pages:", err);
                        });
                    this.fetchInstagramAccounts().then((data) => {
                        this.instagram_pages_list = data;
                        console.log(this.instagram_pages_list);
                    });
                } else {
                    this.alert_class = "danger";
                    this.alert_message =
                        "Une erreur est survenue.Veuillez vous connecter et donner les permissions pour commencer.";
                }
            });
        },

        // Optional: custom login flow (recommended)
        async loginWithFacebook() {
            const FB = await this.loadFacebookSDK();
            FB.login((response) => this.checkLoginState(response), {
                scope: "email,business_management,instagram_basic,instagram_content_publish,instagram_manage_insights,pages_manage_posts,pages_read_user_content,pages_read_engagement",
            });
        },
        async fetchPageToken() {
            const FB = await this.loadFacebookSDK();

            return new Promise((resolve, reject) => {
                FB.api(
                    "/me/accounts?fields=name,picture,id,access_token",
                    function (response) {
                        if (response && response.data) {
                            console.log("✅ Pages fetched:", response.data);
                            resolve(response.data);
                        } else {
                            console.error(
                                "❌ Failed to fetch pages:",
                                response
                            );
                            reject(response);
                        }
                    }
                );
            });
        },
        async fetchInstagramAccounts() {
            const FB = await this.loadFacebookSDK();

            return new Promise((resolve, reject) => {
                // 1️⃣ Get all Facebook pages the user manages
                FB.api(
                    "/me/accounts?fields=name,picture,id,access_token",
                    async (response) => {
                        if (!response || !response.data) {
                            reject("No Facebook pages found");
                            return;
                        }

                        const pages = response.data;
                        const igAccounts = [];

                        // 2️⃣ For each page, get linked Instagram Business Account
                        for (const page of pages) {
                            const pageAccessToken = page.access_token;

                            await new Promise((res) => {
                                FB.api(
                                    `/${page.id}?fields=instagram_business_account`,
                                    { access_token: pageAccessToken },
                                    (pageResponse) => {
                                        if (
                                            pageResponse &&
                                            pageResponse.instagram_business_account &&
                                            pageResponse
                                                .instagram_business_account.id
                                        ) {
                                            const igId =
                                                pageResponse
                                                    .instagram_business_account
                                                    .id;

                                            // 3️⃣ Fetch Instagram account details
                                            FB.api(
                                                `/${igId}?fields=id,username,profile_picture_url`,
                                                {
                                                    access_token:
                                                        pageAccessToken,
                                                },
                                                (igResponse) => {
                                                    if (
                                                        igResponse &&
                                                        igResponse.id
                                                    ) {
                                                        igAccounts.push({
                                                            ...igResponse,
                                                            page_name:
                                                                page.name,
                                                            page_id: page.id,
                                                            access_token : pageAccessToken,
                                                        });
                                                    }
                                                    res();
                                                }
                                            );
                                        } else {
                                            res(); // no IG account linked to this page
                                        }
                                    }
                                );
                            });
                        }

                        console.log(
                            "✅ Linked Instagram accounts:",
                            igAccounts
                        );
                        resolve(igAccounts);
                    }
                );
            });
        },
    },
};
</script>
<style scoped>
/* Layout */
.pages-list-container {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.section-title {
    font-family: "Manrope", sans-serif;
    font-size: 1.25rem;
    font-weight: 800;
    color: #222;
    margin-bottom: 0.75rem;
}

/* Grid Layout */
.grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 1rem;
}

/* Card Design */
.account-card {
    border: 1.5px solid #ea5723;
    background: linear-gradient(145deg, #ea5723, #c9491d);
    color: #fff;
    border-radius: 12px;
    padding: 1rem;
    transition: all 0.25s ease-in-out;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.account-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

/* Card Header */
.card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Text */
.card-title {
    font-family: "Manrope", sans-serif;
    font-size: 16px;
    font-weight: 700;
    line-height: 22px;
}

/* Checkbox */
.checkbox {
    width: 20px;
    height: 20px;
    accent-color: #fff;
    cursor: pointer;
    border-radius: 4px;
}

/* Accessibility / Text */
.alert-text-white {
    color: #fff;
    font-family: Manrope;
    font-size: 16px;
    font-weight: 700;
    line-height: 24px;
}
</style>
