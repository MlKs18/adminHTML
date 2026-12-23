
<script setup>
    let localeAll = [
        {id:1, name:'en'}
    ]
    let locale = 'en'; 

    let setLocale = () => {}

</script>

<template>
    <div class="ml-4">
        <select v-model="locale" @change="setLocale">
            <option v-for="(v, i) in localeAll" :key="i" :value="i">{{v.name}}</option>
        </select>
    </div>
</template>