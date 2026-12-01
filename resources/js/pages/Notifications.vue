<script setup lang="ts">
import { NotificationList } from '@inertiaui/notifications-vue'


defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Notifications', href: '/notifications' },
        ],
    },
});
</script>

<template>
    <NotificationList data="notifications" />
</template>