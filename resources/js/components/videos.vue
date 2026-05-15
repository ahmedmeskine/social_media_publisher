<template>
    <!-- if vide -->
    <div class="row mt-5" v-if="total_videos <= 0 || total_videos==null">
        <div class="col-12">
            <div class="card cardVide" >
                <div class="card-body text-center">
                    <img src="/assets/img/vide_img.svg" alt="" class="mb-4">
                    <h3 class="mb-4" > Aucune vidéo générée pour le moment.</h3>
                    <p>Collez le lien d’un produit et cliquez sur <strong>“Générer”</strong> pour créer votre première
                        vidéo promotionnelle !</p>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-center align-items-center m-3" v-if="loading_videos">
        <div class="spinner-border" role="status" style="height: 4rem; width: 4rem"></div>
    </div>
    <!--liste videos -->
    <div class="row mt-5" v-if="total_videos > 0">
        <div class="col-12">
            <div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slider ref="slider">

                <div class="uk-slider-items uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-3@m py-4">
                    <div class="card video-card" v-for="video in videos" :key="index">

                        <div class="card-header">
                            <img :src="video.images[0].url" :alt="video.title" class="img-fluid">
                            <button class="play-button" @click="setVideo(video.videos[0].url)"
                                data-bs-target="#videoModal" data-bs-toggle="modal">
                                <i class="bi bi-play-fill"></i>
                            </button>
                        </div>

                        <div class="card-body video-info pt-0">
                            <div class="top mb-lg-3 mb-2">
                                <h3 class="video-title">{{ video.title }}</h3>
                                <!--<input type="radio" class="form-check-input">-->
                            </div>

                            <a :href="video.url" class="video-url mb-lg-3 mb-2" target="_blank">{{ video.videos[0].url
                                }}</a>

                            <p class="video-date">Créé le {{ video.videos[[0]].created_at }}</p>


                        </div>
                        <div class="card-footer pt-0">
                            <button class="btn btn-icon" data-bs-toggle="modal" data-bs-target="#playModal"
                                @click="setImage(video.images[0].url)" title="Visualiser">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="15" viewBox="0 0 17 15"
                                    fill="none">
                                    <path
                                        d="M11.9341 0.615479H5.04968C3.97564 0.615479 2.94559 1.04214 2.18612 1.8016C1.42666 2.56107 1 3.59112 1 4.66516V10.3347C1 10.8665 1.10475 11.3931 1.30826 11.8845C1.51178 12.3758 1.81008 12.8222 2.18612 13.1983C2.94559 13.9577 3.97564 14.3844 5.04968 14.3844H11.9341C12.466 14.3844 12.9926 14.2796 13.4839 14.0761C13.9752 13.8726 14.4216 13.5743 14.7977 13.1983C15.1737 12.8222 15.472 12.3758 15.6756 11.8845C15.8791 11.3931 15.9838 10.8665 15.9838 10.3347V4.66516C15.9838 4.13335 15.8791 3.60674 15.6756 3.11541C15.472 2.62408 15.1737 2.17765 14.7977 1.8016C14.4216 1.42556 13.9752 1.12726 13.4839 0.923742C12.9926 0.720227 12.466 0.615479 11.9341 0.615479Z"
                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M1.20239 11.5497L3.42972 8.95791C3.72117 8.66845 4.10367 8.48857 4.5125 8.44872C4.92134 8.40887 5.33138 8.5115 5.67324 8.73923C6.0151 8.96696 6.42515 9.06959 6.83398 9.02974C7.24281 8.98989 7.62532 8.81001 7.91676 8.52055L9.80392 6.6334C10.3462 6.08931 11.0641 5.75559 11.8296 5.6918C12.5951 5.62801 13.3584 5.83829 13.9832 6.28512L15.9999 7.8483M5.25207 6.01785C5.42864 6.01785 5.60347 5.98307 5.76659 5.9155C5.92971 5.84793 6.07793 5.7489 6.20277 5.62405C6.32762 5.4992 6.42666 5.35099 6.49422 5.18787C6.56179 5.02475 6.59657 4.84991 6.59657 4.67335C6.59657 4.49679 6.56179 4.32196 6.49422 4.15884C6.42666 3.99571 6.32762 3.8475 6.20277 3.72265C6.07793 3.5978 5.92971 3.49877 5.76659 3.4312C5.60347 3.36363 5.42864 3.32886 5.25207 3.32886C4.89549 3.32886 4.55351 3.47051 4.30137 3.72265C4.04923 3.97479 3.90758 4.31677 3.90758 4.67335C3.90758 5.02993 4.04923 5.37191 4.30137 5.62405C4.55351 5.87619 4.89549 6.01785 5.25207 6.01785Z"
                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <div class="btns d-flex justify-content-end align-items-center gap-2">
                                <button class="btn btn-secondary" @click="setVideo(video.videos[0].url)"
                                    data-bs-target="#videoModal" data-bs-toggle="modal">Voir la
                                    vidéo</button>
                                <button class="btn btn-primary" @click="toggleForm(video)">Publier</button>
                            </div>
                        </div>
                    </div>
                </div>

                <a class="uk-position-center-left uk-position-small  d-none" href uk-slidenav-previous
                    uk-slider-item="previous"></a>
                <a class="uk-position-center-right uk-position-small  d-none" href uk-slidenav-next
                    uk-slider-item="next"></a>

            </div>
            <div class="d-flex gap-2 align-items-center justify-content-center">
                <button class="btn btnSlide px-0" @click="prevSlide">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M22.5 12C22.5 14.0767 21.8842 16.1068 20.7304 17.8335C19.5767 19.5602 17.9368 20.906 16.0182 21.7007C14.0996 22.4955 11.9884 22.7034 9.95155 22.2982C7.91475 21.8931 6.04383 20.8931 4.57538 19.4246C3.10693 17.9562 2.1069 16.0852 1.70176 14.0484C1.29661 12.0116 1.50455 9.90045 2.29926 7.98182C3.09398 6.0632 4.4398 4.42332 6.16651 3.26957C7.89323 2.11581 9.9233 1.5 12 1.5C14.7848 1.5 17.4555 2.60625 19.4246 4.57538C21.3938 6.54451 22.5 9.21523 22.5 12ZM18 11.25H8.8875L13.0725 7.04475L12 6L6 12L12 18L13.0725 16.9298L8.8875 12.75H18V11.25Z"
                            fill="#EA5723" />
                    </svg>
                </button>
                <button class="btn btnSlide px-0" @click="nextSlide">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M1.5 12C1.5 14.0767 2.11581 16.1068 3.26957 17.8335C4.42332 19.5602 6.0632 20.906 7.98182 21.7007C9.90045 22.4955 12.0116 22.7034 14.0484 22.2982C16.0852 21.8931 17.9562 20.8931 19.4246 19.4246C20.8931 17.9562 21.8931 16.0852 22.2982 14.0484C22.7034 12.0116 22.4955 9.90045 21.7007 7.98182C20.906 6.0632 19.5602 4.42332 17.8335 3.26957C16.1068 2.11581 14.0767 1.5 12 1.5C9.21523 1.5 6.54451 2.60625 4.57538 4.57538C2.60625 6.54451 1.5 9.21523 1.5 12ZM6 11.25H15.1125L10.9275 7.04475L12 6L18 12L12 18L10.9275 16.9298L15.1125 12.75H6V11.25Z"
                            fill="#EA5723" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-4" v-if="total_videos > 0">
            <div class="d-flex gap-2 align-items-center justify-content-center">
                <button class="btn btnSlide px-0" @click="prevPage" v-if="current_page > 1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M22.5 12C22.5 14.0767 21.8842 16.1068 20.7304 17.8335C19.5767 19.5602 17.9368 20.906 16.0182 21.7007C14.0996 22.4955 11.9884 22.7034 9.95155 22.2982C7.91475 21.8931 6.04383 20.8931 4.57538 19.4246C3.10693 17.9562 2.1069 16.0852 1.70176 14.0484C1.29661 12.0116 1.50455 9.90045 2.29926 7.98182C3.09398 6.0632 4.4398 4.42332 6.16651 3.26957C7.89323 2.11581 9.9233 1.5 12 1.5C14.7848 1.5 17.4555 2.60625 19.4246 4.57538C21.3938 6.54451 22.5 9.21523 22.5 12ZM18 11.25H8.8875L13.0725 7.04475L12 6L6 12L12 18L13.0725 16.9298L8.8875 12.75H18V11.25Z"
                            fill="#EA5723" />
                    </svg>
                </button>
                <span>{{ current_page }}/ {{ last_page }}</span>
                <button class="btn btnSlide px-0" @click="nextPage" v-if="current_page < last_page">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M1.5 12C1.5 14.0767 2.11581 16.1068 3.26957 17.8335C4.42332 19.5602 6.0632 20.906 7.98182 21.7007C9.90045 22.4955 12.0116 22.7034 14.0484 22.2982C16.0852 21.8931 17.9562 20.8931 19.4246 19.4246C20.8931 17.9562 21.8931 16.0852 22.2982 14.0484C22.7034 12.0116 22.4955 9.90045 21.7007 7.98182C20.906 6.0632 19.5602 4.42332 17.8335 3.26957C16.1068 2.11581 14.0767 1.5 12 1.5C9.21523 1.5 6.54451 2.60625 4.57538 4.57538C2.60625 6.54451 1.5 9.21523 1.5 12ZM6 11.25H15.1125L10.9275 7.04475L12 6L18 12L12 18L10.9275 16.9298L15.1125 12.75H6V11.25Z"
                            fill="#EA5723" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div class="row container mt-4 mb-4 accounts-container" v-if="show_form">
        <div class="section-title">
            <h2>Publication sur les réseaux sociaux</h2>
        </div>
        <div class="col-md-6">
            <label>Client *</label>
            <v-select :options="clients" label="name" v-model="client_name" class="form-control"
                :class="{ 'is-invalid': errors.client }" @update:modelValue="handleClientChange"></v-select>
        </div>
        <div class="col-12 " v-if="show_accounts">
            <div class="pages-list-container mt-4 mb-4" v-if="facebook_pages.length > 0">
                <h4 class="section-title">📄 Liste des Pages Facebook</h4>

                <div class="grid-container">
                    <div class="account-card" v-for="page in facebook_pages" :key="page.id">
                        <div class="card-header">
                            <span class="card-title">{{ page.page_name }}</span>
                            <input type="radio" class="checkbox" name="pages_facebook"
                                @change="setFacebookPage(page)" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="pages-list-container mt-4 mb-4" v-if="instagram_pages.length > 0">
                <h4 class="section-title">📄 Liste des Pages instagram</h4>

                <div class="grid-container">
                    <div class="account-card" v-for="page in instagram_pages" :key="page.id">
                        <div class="card-header">
                            <span class="card-title">{{ page.page_name }}</span>
                            <input type="radio" class="checkbox" name="pages_instagram"
                                @change="setInstagramPage(page)" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="pages-list-container mt-4 mb-4" v-if="linkedin_pages.length > 0">
                <h4 class="section-title">📄 Liste des Pages LinkedIn</h4>

                <div class="grid-container">
                    <div class="account-card" v-for="page in linkedin_pages" :key="page.id">
                        <div class="card-header">
                            <span class="card-title">{{ page.page_name }}</span>
                            <input type="radio" class="checkbox" name="pages_linkedin"
                                @change="setLinkedinPage(page)" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="pages-list-container mt-4 mb-4" v-if="linkedin_profiles.length > 0">
                <h4 class="section-title">📄 Liste des Profiles LinkedIn</h4>

                <div class="grid-container">
                    <div class="account-card" v-for="page in linkedin_profiles" :key="page.id">
                        <div class="card-header">
                            <span class="card-title">{{ page.first_name }} {{ page.last_name }}</span>
                            <input type="radio" class="checkbox" name="profiles_linkedin"
                                @change="setLinkedinProfile(page)" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="pages-list-container mt-4 mb-4" v-if="tiktok_accounts.length > 0">
                <h4 class="section-title">📄 Liste des Comptes Tiktok</h4>

                <div class="grid-container">
                    <div class="account-card" v-for="page in tiktok_accounts" :key="page.id">
                        <div class="card-header">
                            <span class="card-title">{{ page.open_id }}</span>
                            <input type="radio" class="checkbox" name="comptes_tiktok" @change="setPageTiktok(page)" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 btns d-flex justify-content-end gap-2 mt-3">
                <button class="btn btn-secondary" @click="cancelPublish()">
                    Annuler
                </button>
                <button class="btn btn-primary" @click="savePublish()">Publier</button>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade modalImage" id="playModal" tabindex="-1" aria-labelledby="playModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header px-0">
                    <button type="button" class="btn btnclose shadow-none" data-bs-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                            <path d="M1.9585 1.95825L19.0418 19.0416M1.9585 19.0416L19.0418 1.95825" stroke="white"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body text-center p-0">

                    <img :src="image" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Video -->
    <div class="modal fade modalImage" id="videoModal" tabindex="-1" aria-labelledby="playModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header px-0">
                    <button type="button" class="btn btnclose shadow-none" data-bs-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                            <path d="M1.9585 1.95825L19.0418 19.0416M1.9585 19.0416L19.0418 1.95825" stroke="white"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body text-center p-0">

                    <video :src="video" alt="" controls allowfullscreen></video>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from 'axios';
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
export default {
    components: {
        "v-select": vSelect,
    },
    data() {
        return {
            activeIndex: 0,
            sliderInstance: null,
            current_page: 1,
            last_page: 0,
            total_videos: 0,
            image: null,
            video: null,
            loading_videos: false,
            selected_client: null,
            show_form: false,
            show_accounts: false,
            client_name: null,
            videos: [],
            clients: [],
            facebook_pages: [],
            linkedin_profiles: [],
            linkedin_pages: [],
            instagram_pages: [],
            tiktok_accounts: [],
            selected_page_facebook: null,
            selected_page_instagram: null,
            selected_page_linkedin: null,
            selected_profile_linkedin: null,
            selected_page_tiktok: null,
            selected_video: null,
            errors: {},

        };
    },
    mounted() {
        // Récupère le slider via l'élément DOM
        this.sliderInstance = UIkit.slider(this.$refs.slider);
        this.getVideos(1).then((data) => {
            this.loadVideos(data);
        })
        this.getAllClients().then((data) => {
            this.clients = data;
        })
    },
    methods: {
        prevSlide() {
            // UIkit déclenche l'événement sur le DOM
            this.$refs.slider.querySelector('[uk-slider-item="previous"]').click();
        },
        nextSlide() {
            this.$refs.slider.querySelector('[uk-slider-item="next"]').click();
        },
        nextPage() {
            this.current_page += 1;
            this.getVideos(this.current_page).then((data) => {
                this.loadVideos(data);
            });
        },
        prevPage() {
            this.current_page -= 1;
            this.getVideos(this.current_page).then((data) => {
                this.loadVideos(data);
            });
        },
        setImage(imageUrl) {
            this.image = imageUrl
        },
        setVideo(videoUrl) {
            this.video = videoUrl
        },
        loadVideos(data) {
            this.videos = data.data;
            this.current_page = data.current_page;
            this.total_videos = data.total;
            this.last_page = data.last_page;
        },

        handleClientChange(newClient) {
            if (newClient != null) {
                this.show_accounts = true;
                this.client_name = newClient.name;
                this.selected_client = newClient;
                this.facebook_pages = newClient.facebook_pages;
                this.linkedin_pages = newClient.linkedin_pages;
                this.linkedin_profiles = newClient.linkedin_profiles;
                this.instagram_pages = newClient.instagram_pages;
                this.tiktok_accounts = newClient.tiktok_pages;
                console.log(newClient);
            } else {
                this.show_accounts = false;
                this.client_name = null;
                this.selected_client = null;
                this.linkedin_pages = null;
                this.linkedin_profiles = null;
                this.instagram_pages = null;
                this.tiktok_accounts = null;
                this.selected_page_facebook = null;
                this.selected_page_instagram = null;
                this.selected_page_linkedin = null;
                this.selected_profile_linkedin = null;
                this.selected_page_tiktok = null;
            }


        },
        toggleForm(video) {
            this.selected_video = video;
            this.show_form = true;
            this.show_accounts = false;
            this.client_name = null;
            this.selected_client = null;
            this.linkedin_pages = null;
            this.linkedin_profiles = null;
            this.instagram_pages = null;
            this.tiktok_accounts = null;
        },
        async getVideos(page) {
            let formdata = new FormData();
            formdata.append('page', page);
            this.loading_videos = true;
            return await axios.post('/api/videos', formdata).then((response) => {
                this.loading_videos = false;
                return response.data;
            }).catch((e) => {
                this.loading_videos = false;
                this.$toast.error("Une erreur est survenue", {
                    autoClose: 2000,
                });
                return [];
            })
        },
        async getAllClients() {

            return await axios.get('/api/clients/all').then((response) => {

                return response.data;
            }).catch((e) => {

                this.$toast.error("Une erreur est survenue", {
                    autoClose: 2000,
                });
                return [];
            })
        },
        setLinkedinPage(page) {
            this.selected_page_linkedin = page;
        },
        setLinkedinProfile(page) {
            this.selected_profile_linkedin = page;
        },
        setFacebookPage(page) {
            this.selected_page_facebook = page;
        },
        setInstagramPage(page) {
            this.selected_page_instagram = page;
        },
        setPageTiktok(page) {
            this.selected_page_tiktok = page;
        },
        async savePublish() {

            let formdata = new FormData();

            formdata.append('facebook_page', JSON.stringify(this.selected_page_facebook));
            formdata.append('instagram_page', JSON.stringify(this.selected_page_instagram));
            formdata.append('linkedin_page', JSON.stringify(this.selected_page_linkedin));
            formdata.append('tiktok_page', JSON.stringify(this.selected_page_tiktok));
            formdata.append('linkedin_profile', JSON.stringify(this.selected_profile_linkedin));
            formdata.append('video', JSON.stringify(this.selected_video));
            await axios.post('/api/videos/publish', formdata).then((response) => {
                console.log(response);
                if (response.data.status == 200) {
                    this.$toast.success(response.data.message, {
                        autoClose: 2000,
                    });
                    this.cancelPublish();
                } else {
                    this.$toast.error(response.data.message, {
                        autoClose: 2000,
                    });
                }


            }).catch((e) => {
                this.$toast.error("Une erreur est survenue", {
                    autoClose: 2000,
                });
                console.log(e);

            })

        },
        cancelPublish() {
            this.show_form = false;
            this.client_name = null;
            this.selected_client = null;
            this.linkedin_pages = null;
            this.linkedin_profiles = null;
            this.instagram_pages = null;
            this.tiktok_accounts = null;
            this.selected_page_facebook = null;
            this.selected_page_instagram = null;
            this.selected_page_linkedin = null;
            this.selected_profile_linkedin = null;
            this.selected_page_tiktok = null;
        },

    },

};
</script>
<style scoped>
.accounts-container {

    background: linear-gradient(to left, #1A9B8E, #4A4A4A);
    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    padding: 25px;
    min-height: 500px;
}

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