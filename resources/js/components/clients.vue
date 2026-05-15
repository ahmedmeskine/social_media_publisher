<template>
    <div class="row align-items-center">
        <div class="col-lg-8 col-md-8 col-sm-8 col-12 section-title">
            <h2 class="mb-3 text-start">Liste des clients</h2>
            <p class="text-start mb-3">Gérez facilement vos clients et leurs informations</p>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-12 d-flex justify-content-end btns">
            <a @click="addUser" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M5 10H10M10 10H15M10 10V15M10 10V5" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                Ajouter un client
            </a>
        </div>
    </div>

    <div class="mt-5">
        <div class="row mt-5">
            <div class="d-flex justify-content-center align-items-center m-3" v-if="loading_clients">
                <div class="spinner-border" role="status" style="height: 4rem; width: 4rem"></div>
            </div>
            <div class="d-flex justify-content-center" v-if="total_clients == 0">
                <div class="alert-text-white mb-2">
                    Aucun client touvé <i class="bi bi-exclamation-circle"></i>
                </div>
            </div>
            <div class="col-12" v-if="total_clients > 0">
                <div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slider ref="slider">

                    <div class="uk-slider-items uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-3@m py-4">
                        <div class="card cardClient" v-for="item in clients" :key="index">
                            <div class="card-header pb-0">
                                <div class="box">
                                    <img :src="item.image_url" />
                                </div>
                            </div>

                            <div class="card-body py-2">
                                <h4 class="mb-lg-3 mb-2">{{ item.name }}</h4>
                                <p>{{ item.description != "" && item.description != null && item.description.length >
                                    248 ?
                                    item.description.slice(0, 248) + '...' : item.description }}</p>

                            </div>
                            <div class="card-footer pt-0 accounts-count">
                                <span href="" class="mb-lg-3 mb-2" style="text-align: center;" data-toggle="tooltip" data-placement="bottom" title="Pages Facebook">
                                    <img src="/assets/img/fb.svg" alt="">
                                    <p class="page_counter">{{ item.facebook_pages.length }}</p>
                                </span>
                                <span href="" class="mb-lg-3 mb-2" style="text-align: center;" data-toggle="tooltip" data-placement="bottom" title="Pages Instagram">
                                    <img src="/assets/img/instagram.svg" alt="">
                                    <p class="page_counter">{{ item.instagram_pages.length }}</p>
                                </span>
                                <span href="" class="mb-lg-3 mb-2" style="text-align: center;" data-toggle="tooltip" data-placement="bottom" title="Profiles LinkedIn">
                                    <img src="/assets/img/linkedin.svg" alt="">
                                    <p class="page_counter">{{ item.linkedin_profiles.length }}</p>
                                </span>
                                <span href="" class="mb-lg-3 mb-2" style="text-align: center;" data-toggle="tooltip" data-placement="bottom" title="Pages LinkedIn">
                                    <img src="/assets/img/linkedin.svg" alt="">
                                    <p class="page_counter">{{ item.linkedin_pages.length }}</p>
                                </span>
                                <span href="" class="mb-lg-3 mb-2" style="text-align: center;" data-toggle="tooltip" data-placement="bottom" title="Pages TikTok">
                                    <img src="/assets/img/tik-tok.svg" alt="">
                                    <p class="page_counter">{{ item.tiktok_pages.length }}</p>
                                </span>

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
            <div class="d-flex justify-content-end mt-4" v-if="total_clients > 0">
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
    </div>
</template>
<script>
import axios from 'axios';

export default {
    data() {
        return {
            activeIndex: 0,
            sliderInstance: null,
            current_page: 1,
            last_page: 0,
            total_clients: 0,
            loading_clients: true,
            clients: [

            ]
        };
    },
    mounted() {
        // Récupère le slider via l'élément DOM
        this.sliderInstance = UIkit.slider(this.$refs.slider);
        this.getClients(1).then((data) => {
            this.loadClients(data);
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
            this.getClients(this.current_page).then((data) => {
                this.loadClients(data);
            });
        },
        prevPage() {
            this.current_page -= 1;
            this.getClients(this.current_page).then((data) => {
                this.loadClients(data);
            });
        },
        loadClients(data) {
            this.clients = data.data;
            this.current_page = data.current_page;
            this.total_clients = data.total;
            this.last_page = data.last_page;
        },
        addUser() {
            sessionStorage.removeItem('name');
            sessionStorage.removeItem('description');
            sessionStorage.removeItem('linkedin_pages');
            sessionStorage.removeItem('linkedin_profiles');
            sessionStorage.removeItem('linkedin_access_token');
            sessionStorage.removeItem('linkedin_expiration');
            sessionStorage.removeItem('tiktok_account');
            sessionStorage.removeItem("facebook_pages");
            sessionStorage.removeItem("instagram_pages");
            window.location.href = '/clients/add'
        },
        async getClients(page) {
            this.loading_clients = true;
            let formdata = new FormData();
            formdata.append('page', page);
            return await axios.post('/api/clients', formdata).then((response) => {
                this.loading_clients = false;
                return response.data;
            }).catch((e) => {
                this.loading_clients = false;
                this.$toast.error("Une erreur est survenue", {
                    autoClose: 2000,
                });
                return [];
            })
        }
    },

};
</script>
<style scoped>
.accounts-count {
    display: flex;
    justify-content: space-around;
    align-content: space-around;
}

.accounts-count span img {
    height: 2rem;
    width: 2rem;
}

.cardClient .card-header .box img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
}

.alert-text-white {
    color: #fff;
    font-family: Manrope;
    font-size: 16px;
    font-weight: 700;
    line-height: 24px;
}

.page_counter {
    margin-top: 3px;
    font-family: Manrope;
    font-size: 13px;
    font-style: normal;
    font-weight: 700;
    line-height: 23px;
    background: #93ccd2;
    border-radius: 50%;
    padding: 3px;
}
</style>