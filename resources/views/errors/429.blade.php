@extends('errors::minimal')

@section('title', 'Too Many Requests')
@section('code', '429')
@section('message', 'Too Many Requests')
@section('description', 'You have made too many request in a short time. Please wait for a while before trying again.')