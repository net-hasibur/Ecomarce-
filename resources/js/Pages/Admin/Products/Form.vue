<script
    setup>    import Shell from '../../../Components/Shell.vue'; import { useForm } from '@inertiajs/vue3'; import { ref } from 'vue'; const props = defineProps({ product: Object, categories: Array }); const preview = ref(props.product.image_path ? `/storage/${props.product.image_path}` : ''); const form = useForm({ name: props.product.name || '', slug: props.product.slug || '', description: props.product.description || '', price: props.product.price || '', stock: props.product.stock || 0, category_id: props.product.category_id || '', image_file: null, is_active: props.product.is_active ?? true }); const file = e => { form.image_file = e.target.files[0]; preview.value = form.image_file ? URL.createObjectURL(form.image_file) : '' }; const save = () => props.product.id ? form.post(`/admin/products/${props.product.id}`, { _method: 'put', forceFormData: true }) : form.post('/admin/products', { forceFormData: true });</script>
<template>
    <Shell>
        <section class="mx-auto max-w-2xl px-5 py-14">
            <h1 class="text-3xl font-black">{{ product.id ? 'Edit product' : 'Add product' }}</h1>
            <form @submit.prevent="save" class="mt-7 grid gap-4 rounded-2xl bg-white p-7 shadow-sm"><input
                    v-model="form.name" class="rounded-xl border p-3" placeholder="Product name"><input
                    v-model="form.slug" class="rounded-xl border p-3" placeholder="URL slug (optional)"><textarea
                    v-model="form.description" class="rounded-xl border p-3" placeholder="Description"></textarea>
                <div class="grid gap-4 sm:grid-cols-2"><input v-model="form.price" class="rounded-xl border p-3"
                        type="number" step=".01" placeholder="Price"><input v-model="form.stock"
                        class="rounded-xl border p-3" type="number" placeholder="Stock"></div><select
                    v-model="form.category_id" class="rounded-xl border p-3">
                    <option value="">Choose category</option>
                    <option v-for="c in categories" :value="c.id">{{ c.name }}</option>
                </select>
                <div class="rounded-xl border border-dashed p-4"><label class="block text-sm font-bold">Product
                        image<input @change="file" class="mt-2 block w-full text-sm" type="file"
                            accept="image/png,image/jpeg,image/webp"></label>
                    <p class="mt-1 text-xs text-slate-500">PNG, JPG or WebP — maximum 4 MB.</p><img v-if="preview"
                        :src="preview" class="mt-3 h-40 w-40 rounded-xl object-cover">
                    <p v-else class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-500">No image uploaded yet.</p>
                </div><label><input v-model="form.is_active" type="checkbox"> Visible in storefront</label><button
                    class="rounded-xl bg-orange-500 p-3 font-bold">Save product</button>
            </form>
        </section>
    </Shell>
</template>
