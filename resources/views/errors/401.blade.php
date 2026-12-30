@extends('errors::minimal')

@section('title', 'Unauthorized')
@section('code', '401')
@section('message', 'Unauthorized - Login Required')
@section('description', 'You need to log in to access this page. Please sign in to your YummLog account and try again.')