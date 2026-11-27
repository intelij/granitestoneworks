<script setup lang="ts">
import { computed } from 'vue';
import PageHero from '@/components/site/PageHero.vue';
import Seo from '@/components/site/Seo.vue';
import type { SeoMeta } from '@/types/site';

const props = defineProps<{
    seo: SeoMeta;
    document: 'privacy' | 'terms';
}>();

const isPrivacy = computed(() => props.document === 'privacy');
</script>

<template>
    <Seo :seo="seo" />

    <PageHero
        :eyebrow="isPrivacy ? 'Legal' : 'Legal'"
        :title="isPrivacy ? 'Privacy Policy' : 'Terms &amp; Conditions'"
        :subtitle="
            isPrivacy
                ? 'How Granitestoneworks collects, uses and protects your personal information.'
                : 'Terms and conditions for using this website and engaging Granitestoneworks services.'
        "
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
            <div v-if="isPrivacy" class="prose-stone">
                <h2>1. Information we collect</h2>
                <p>
                    When you contact us or submit a quote request, we collect
                    the information you provide — such as your name, WhatsApp
                    number, email address, country, city and details about your
                    project, including any photos or plans you upload.
                </p>
                <h2>2. How we use your information</h2>
                <p>
                    We use your information to respond to your enquiry, prepare
                    quotations, discuss designs, coordinate fabrication and
                    installation, and keep you updated on your project —
                    including sending completion photographs where requested.
                </p>
                <h2>3. Sharing your information</h2>
                <p>
                    We do not sell your personal information. We may share
                    details with trusted installers or suppliers only where
                    needed to complete your project.
                </p>
                <h2>4. Data retention</h2>
                <p>
                    Enquiry and project records are kept for as long as
                    reasonably needed to serve you and maintain business
                    records. You may ask us to delete your information at any
                    time.
                </p>
                <h2>5. Security</h2>
                <p>
                    Quote submissions are stored securely. Uploaded files are
                    stored privately and are only accessible to our team.
                </p>
                <h2>6. Your rights</h2>
                <p>
                    You may request a copy of the information we hold about you,
                    ask us to correct it, or ask us to delete it, by contacting
                    us through the details on this website.
                </p>
                <h2>7. Changes to this policy</h2>
                <p>
                    We may update this policy from time to time. The latest
                    version will always be published on this page.
                </p>
                <p><em>Last updated: [DATE — to be supplied].</em></p>
            </div>

            <div v-else class="prose-stone">
                <h2>1. About these terms</h2>
                <p>
                    These terms govern your use of the Granitestoneworks website
                    and any enquiry you make through it. By using this website
                    you accept these terms.
                </p>
                <h2>2. Quotations</h2>
                <p>
                    Quotations are prepared based on the information you provide
                    and are subject to measurement, stone availability and
                    design confirmation. A quotation does not constitute a
                    contract until formally accepted and the agreed deposit
                    terms are confirmed by Granitestoneworks.
                </p>
                <h2>3. Designs and materials</h2>
                <p>
                    Natural stone varies in colour, pattern and veining.
                    Photographs and example designs on this website are
                    indicative only; availability and final appearance may vary.
                </p>
                <h2>4. Remote orders</h2>
                <p>
                    Customers outside Zimbabwe may coordinate projects remotely.
                    The specific process, payment arrangements and delivery
                    terms will be confirmed in writing for each project.
                </p>
                <h2>5. Intellectual property</h2>
                <p>
                    Content on this website — including text, design and
                    branding — belongs to Granitestoneworks unless otherwise
                    indicated. Some photographs are used under free-stock
                    licences as design inspiration.
                </p>
                <h2>6. Liability</h2>
                <p>
                    This website provides general information only and does not
                    constitute professional advice. Project-specific terms are
                    agreed individually in writing.
                </p>
                <h2>7. Contact</h2>
                <p>
                    Questions about these terms can be directed through the
                    contact details on this website.
                </p>
                <p><em>Last updated: [DATE — to be supplied].</em></p>
            </div>
        </div>
    </section>
</template>
