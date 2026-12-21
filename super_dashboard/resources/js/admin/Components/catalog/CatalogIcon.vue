<script setup lang="ts">
/**
 * Renders one of the icon names offered by App\Sections\SectionRegistry::ICONS (kebab-case lucide names).
 * Unknown / legacy names fall back to a neutral tag icon instead of rendering nothing.
 */
import {
    Award, Baby, Backpack, BadgeCheck, Banknote, Bed, Binoculars, Briefcase, Building2, Bus, CalendarDays, Camera, Car, Clock, Coffee,
    Compass, CreditCard, FileText, Footprints, Gem, Globe, Handshake, Headset, Heart, Hotel, Landmark, Languages, Leaf, LifeBuoy,
    Luggage, Map, MapPin, MessageCircle, Mountain, Phone, Plane, Route, Sailboat, ShieldCheck, Ship, Sparkles, Star, Sun, Tag, Tent,
    ThumbsUp, Ticket, TreePalm, Umbrella, Users, Utensils, Wallet, Waves, Wine,
} from '@lucide/vue';
import type { Component } from 'vue';

const ICONS: Record<string, Component> = {
    compass: Compass, map: Map, 'map-pin': MapPin, route: Route, plane: Plane, hotel: Hotel, bed: Bed, car: Car, bus: Bus, ship: Ship,
    sailboat: Sailboat, luggage: Luggage, ticket: Ticket, 'calendar-days': CalendarDays, clock: Clock, wallet: Wallet,
    'credit-card': CreditCard, banknote: Banknote, 'shield-check': ShieldCheck, 'badge-check': BadgeCheck, headset: Headset,
    'message-circle': MessageCircle, phone: Phone, users: Users, heart: Heart, star: Star, sparkles: Sparkles, gem: Gem, award: Award,
    'thumbs-up': ThumbsUp, camera: Camera, binoculars: Binoculars, mountain: Mountain, tent: Tent, backpack: Backpack,
    footprints: Footprints, 'tree-palm': TreePalm, waves: Waves, umbrella: Umbrella, sun: Sun, leaf: Leaf, utensils: Utensils, wine: Wine,
    coffee: Coffee, landmark: Landmark, globe: Globe, languages: Languages, 'file-text': FileText, briefcase: Briefcase,
    handshake: Handshake, 'life-buoy': LifeBuoy, baby: Baby,
    // legacy names used by seeded categories
    building: Building2, 'building-2': Building2,
};

defineProps<{ name?: string | null }>();
</script>

<template>
    <component :is="(name && ICONS[name]) || Tag" aria-hidden="true" />
</template>
