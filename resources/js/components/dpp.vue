<template>
    <section class="hero-section">
        <div class="container-xl">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="hero-title mb-4">
                        Transformez un simple lien produit en vidéo captivante
                    </h1>

                    <div class="hero-subtitle mb-4">
                        <p class="mb-2">
                            Collez le lien de votre produit, cliquez sur <strong>Générer,</strong>
                        </p>
                        <p class="mb-2">et laissez notre technologie faire le reste.</p>
                        <p>
                            En quelques secondes, obtenez <strong>une vidéo promotionnelle prête à publier</strong> sur
                            vos réseaux sociaux
                        </p>
                    </div>

                    <div class="url-input-wrapper mb-4">
                        <input type="url" class="form-control url-input" v-model="url"
                            :class="{ 'is-invalid': errors.url }" placeholder="https://www.exemple.com/produit/12345">
                    </div>
                    <div class="alert-text-white mb-2" v-if="errors.url">
                        {{ errors.url[0] }} <i class="bi bi-exclamation-circle"></i>
                    </div>

                    <button class="btn btn-secondary btn-lg" :disabled="show_loading" @click="genDPP">
                        <span v-if="!show_loading"> Générer ma vidéo magique</span>
                        <div v-if="show_loading" class="spinner-border" role="status" style="height: 4rem; width: 4rem">
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </section>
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
            url: "",
            show_loading: false,
            errors: {},

        };
    },
    mounted() {

    },
    methods: {



        async genDPP() {
            this.errors = {};
            this.show_loading = true;
            if (this.url == "" || this.url == null) {
                this.errors['url'] = ['Le lien de produit est obligatoire.'];
                return;
            }
            let formdata = new FormData();

            formdata.append('url', this.url);

            await axios.post('/api/videos/gen_dpp', formdata).then((response) => {
                console.log(response);
                if (response.data.status == 200) {
                    this.$toast.success(response.data.message, {
                        autoClose: 2000,
                    });
                    this.url = "";
                } else {
                    this.$toast.error(response.data.message, {
                        autoClose: 2000,
                    });
                }
                this.show_loading = false;


            }).catch((e) => {
                this.$toast.error("Une erreur est survenue", {
                    autoClose: 2000,
                });
                console.log(e);
                this.show_loading = false;
            })


        },


    },

};
</script>