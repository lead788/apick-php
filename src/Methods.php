<?php

declare(strict_types=1);

namespace Apick;

/**
 * 서비스별 메서드(자동 생성, 직접 고치지 않는다).
 */
trait Methods
{
	/** POST /rest/biz_detail */
	public function businessDetails(array $params = [], array $options = []): Result
	{
		return $this->call('businessDetails', $params, $options);
	}

	/** POST /rest/venture_biz_info */
	public function ventureBusiness(array $params = [], array $options = []): Result
	{
		return $this->call('ventureBusiness', $params, $options);
	}

	/** POST /rest/ecommerce_registration */
	public function ecommerceRegistration(array $params = [], array $options = []): Result
	{
		return $this->call('ecommerceRegistration', $params, $options);
	}

	/** POST /rest/parcel_tracking */
	public function trackParcel(array $params = [], array $options = []): Result
	{
		return $this->call('trackParcel', $params, $options);
	}

	/** POST /rest/parcel_tracking_auto */
	public function trackParcelAuto(array $params = [], array $options = []): Result
	{
		return $this->call('trackParcelAuto', $params, $options);
	}

	/** POST /rest/check_email_valid */
	public function validateEmail(array $params = [], array $options = []): Result
	{
		return $this->call('validateEmail', $params, $options);
	}

	/** POST /rest/check_phone_valid */
	public function validatePhone(array $params = [], array $options = []): Result
	{
		return $this->call('validatePhone', $params, $options);
	}

	/** POST /rest/holiday_info */
	public function holidays(array $params = [], array $options = []): Result
	{
		return $this->call('holidays', $params, $options);
	}

	/** POST /rest/search_juso */
	public function searchAddress(array $params = [], array $options = []): Result
	{
		return $this->call('searchAddress', $params, $options);
	}

	/** POST /rest/vehicle_model_info */
	public function vehicleModelInfo(array $params = [], array $options = []): Result
	{
		return $this->call('vehicleModelInfo', $params, $options);
	}

	/** POST /rest/vehicle_catalog */
	public function vehicleCatalog(array $params = [], array $options = []): Result
	{
		return $this->call('vehicleCatalog', $params, $options);
	}

	/** POST /rest/ocr */
	public function ocr(array $params = [], array $options = []): Result
	{
		return $this->call('ocr', $params, $options);
	}

	/** POST /rest/business_doc_ocr */
	public function readBusinessDocument(array $params = [], array $options = []): Result
	{
		return $this->call('readBusinessDocument', $params, $options);
	}

	/** POST /rest/face_similarity */
	public function faceSimilarity(array $params = [], array $options = []): Result
	{
		return $this->call('faceSimilarity', $params, $options);
	}

	/** POST /rest/hide_rrn */
	public function maskResidentNumber(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('maskResidentNumber', $params, $options);
	}

	/** POST /rest/identity_document_residence_card */
	public function maskResidenceCard(array $params = [], array $options = []): Result
	{
		return $this->call('maskResidenceCard', $params, $options);
	}

	/** POST /rest/identity_document_passport */
	public function maskPassport(array $params = [], array $options = []): Result
	{
		return $this->call('maskPassport', $params, $options);
	}

	/** POST /rest/identity_document_id_card */
	public function maskIdCard(array $params = [], array $options = []): Result
	{
		return $this->call('maskIdCard', $params, $options);
	}

	/** POST /rest/identity_document_driver_license */
	public function maskDriverLicense(array $params = [], array $options = []): Result
	{
		return $this->call('maskDriverLicense', $params, $options);
	}

	/** POST /rest/nslookup */
	public function dnsLookup(array $params = [], array $options = []): Result
	{
		return $this->call('dnsLookup', $params, $options);
	}

	/** POST /rest/location */
	public function geolocate(array $params = [], array $options = []): Result
	{
		return $this->call('geolocate', $params, $options);
	}

	/** POST /rest/whois */
	public function whois(array $params = [], array $options = []): Result
	{
		return $this->call('whois', $params, $options);
	}

	/** POST /rest/google_search */
	public function googleSearch(array $params = [], array $options = []): Result
	{
		return $this->call('googleSearch', $params, $options);
	}

	/** POST /rest/google_image_search */
	public function googleImageSearch(array $params = [], array $options = []): Result
	{
		return $this->call('googleImageSearch', $params, $options);
	}

	/** POST /rest/google_news_search */
	public function googleNewsSearch(array $params = [], array $options = []): Result
	{
		return $this->call('googleNewsSearch', $params, $options);
	}

	/** POST /rest/google_shopping_search */
	public function googleShoppingSearch(array $params = [], array $options = []): Result
	{
		return $this->call('googleShoppingSearch', $params, $options);
	}

	/** POST /rest/google_maps_search */
	public function googleMapsSearch(array $params = [], array $options = []): Result
	{
		return $this->call('googleMapsSearch', $params, $options);
	}

	/** POST /rest/google_rank_check */
	public function googleRankCheck(array $params = [], array $options = []): Result
	{
		return $this->call('googleRankCheck', $params, $options);
	}

	/** POST /rest/instagram_profile */
	public function instagramProfile(array $params = [], array $options = []): Result
	{
		return $this->call('instagramProfile', $params, $options);
	}

	/** POST /rest/instagram_post */
	public function instagramPost(array $params = [], array $options = []): Result
	{
		return $this->call('instagramPost', $params, $options);
	}

	/** POST /rest/tiktok_profile */
	public function tiktokProfile(array $params = [], array $options = []): Result
	{
		return $this->call('tiktokProfile', $params, $options);
	}

	/** POST /rest/amazon_product */
	public function amazonProduct(array $params = [], array $options = []): Result
	{
		return $this->call('amazonProduct', $params, $options);
	}

	/** POST /rest/x_profile */
	public function xProfile(array $params = [], array $options = []): Result
	{
		return $this->call('xProfile', $params, $options);
	}

	/** POST /rest/x_post */
	public function xPost(array $params = [], array $options = []): Result
	{
		return $this->call('xPost', $params, $options);
	}

	/** POST /rest/coupang_product */
	public function coupangProduct(array $params = [], array $options = []): Result
	{
		return $this->call('coupangProduct', $params, $options);
	}

	/** POST /rest/naver_shopping_product */
	public function naverShoppingProduct(array $params = [], array $options = []): Result
	{
		return $this->call('naverShoppingProduct', $params, $options);
	}

	/** POST /rest/linkedin_profile */
	public function linkedinProfile(array $params = [], array $options = []): Result
	{
		return $this->call('linkedinProfile', $params, $options);
	}

	/** POST /rest/linkedin_company */
	public function linkedinCompany(array $params = [], array $options = []): Result
	{
		return $this->call('linkedinCompany', $params, $options);
	}

	/** POST /rest/linkedin_job */
	public function linkedinJob(array $params = [], array $options = []): Result
	{
		return $this->call('linkedinJob', $params, $options);
	}

	/** POST /rest/court_auction */
	public function courtAuction(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuction', $params, $options);
	}

	/** POST /rest/court_auction_search */
	public function courtAuctionSearch(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuctionSearch', $params, $options);
	}

	/** POST /rest/court_auction_changes */
	public function courtAuctionChanges(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuctionChanges', $params, $options);
	}

	/** POST /rest/court_auction_photos */
	public function courtAuctionPhotos(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuctionPhotos', $params, $options);
	}

	/** POST /rest/court_auction_docs */
	public function courtAuctionDocs(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuctionDocs', $params, $options);
	}

	/** POST /rest/court_auction_docs/status */
	public function courtAuctionDocsStatus(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuctionDocsStatus', $params, $options);
	}

	/** GET /rest/court_auction_jobs */
	public function courtAuctionJob(array $params = [], array $options = []): Result
	{
		return $this->call('courtAuctionJob', $params, $options);
	}

	/** GET /rest/court_auction_jobs */
	public function courtAuctionJobFile(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('courtAuctionJobFile', $params, $options);
	}

	/** POST /rest/bid_notice */
	public function bidNotice(array $params = [], array $options = []): Result
	{
		return $this->call('bidNotice', $params, $options);
	}

	/** POST /rest/bid_award */
	public function bidAward(array $params = [], array $options = []): Result
	{
		return $this->call('bidAward', $params, $options);
	}

	/** POST /rest/dart_disclosure */
	public function dartDisclosure(array $params = [], array $options = []): Result
	{
		return $this->call('dartDisclosure', $params, $options);
	}

	/** POST /rest/dart_company */
	public function dartCompany(array $params = [], array $options = []): Result
	{
		return $this->call('dartCompany', $params, $options);
	}

	/** POST /rest/dart_financials */
	public function dartFinancials(array $params = [], array $options = []): Result
	{
		return $this->call('dartFinancials', $params, $options);
	}

	/** POST /rest/rtms_trade */
	public function rtmsTrade(array $params = [], array $options = []): Result
	{
		return $this->call('rtmsTrade', $params, $options);
	}

	/** POST /rest/rtms_rent */
	public function rtmsRent(array $params = [], array $options = []): Result
	{
		return $this->call('rtmsRent', $params, $options);
	}

	/** POST /rest/registry_doc_verify */
	public function registryDocVerify(array $params = [], array $options = []): Result
	{
		return $this->call('registryDocVerify', $params, $options);
	}

	/** POST /rest/corp_finance */
	public function corpFinance(array $params = [], array $options = []): Result
	{
		return $this->call('corpFinance', $params, $options);
	}

	/** POST /rest/bldrgst */
	public function buildingRegister(array $params = [], array $options = []): Result
	{
		return $this->call('buildingRegister', $params, $options);
	}

	/** POST /rest/app_reviews */
	public function appReviews(array $params = [], array $options = []): Result
	{
		return $this->call('appReviews', $params, $options);
	}

	/** POST /rest/vehicle_emission */
	public function vehicleEmission(array $params = [], array $options = []): Result
	{
		return $this->call('vehicleEmission', $params, $options);
	}

	/** POST /rest/exchange_rate */
	public function exchangeRate(array $params = [], array $options = []): Result
	{
		return $this->call('exchangeRate', $params, $options);
	}

	/** POST /rest/vehicle_recall */
	public function vehicleRecall(array $params = [], array $options = []): Result
	{
		return $this->call('vehicleRecall', $params, $options);
	}

	/** POST /rest/hipass_unpaid */
	public function hipassUnpaid(array $params = [], array $options = []): Result
	{
		return $this->call('hipassUnpaid', $params, $options);
	}

	/** POST /rest/vehicle_tax_calc */
	public function vehicleTaxCalc(array $params = [], array $options = []): Result
	{
		return $this->call('vehicleTaxCalc', $params, $options);
	}

	/** POST /rest/geo_standardize */
	public function geoStandardize(array $params = [], array $options = []): Result
	{
		return $this->call('geoStandardize', $params, $options);
	}

	/** POST /rest/geo_batch_geocode */
	public function geoBatchGeocode(array $params = [], array $options = []): Result
	{
		return $this->call('geoBatchGeocode', $params, $options);
	}

	/** POST /rest/geo_reverse */
	public function geoReverse(array $params = [], array $options = []): Result
	{
		return $this->call('geoReverse', $params, $options);
	}

	/** POST /rest/geo_address_search */
	public function geoAddressSearch(array $params = [], array $options = []): Result
	{
		return $this->call('geoAddressSearch', $params, $options);
	}

	/** POST /rest/geo_place_search */
	public function geoPlaceSearch(array $params = [], array $options = []): Result
	{
		return $this->call('geoPlaceSearch', $params, $options);
	}

	/** POST /rest/geo_admin_code */
	public function geoAdminCode(array $params = [], array $options = []): Result
	{
		return $this->call('geoAdminCode', $params, $options);
	}

	/** POST /rest/geo_compare_address */
	public function geoCompareAddress(array $params = [], array $options = []): Result
	{
		return $this->call('geoCompareAddress', $params, $options);
	}

	/** POST /rest/geo_measure */
	public function geoMeasure(array $params = [], array $options = []): Result
	{
		return $this->call('geoMeasure', $params, $options);
	}

	/** POST /rest/geo_geojson_analyze */
	public function geoGeojsonAnalyze(array $params = [], array $options = []): Result
	{
		return $this->call('geoGeojsonAnalyze', $params, $options);
	}

	/** POST /rest/geo_address_quality */
	public function geoAddressQuality(array $params = [], array $options = []): Result
	{
		return $this->call('geoAddressQuality', $params, $options);
	}

	/** POST /rest/geo_address_autocomplete */
	public function geoAddressAutocomplete(array $params = [], array $options = []): Result
	{
		return $this->call('geoAddressAutocomplete', $params, $options);
	}

	/** POST /rest/geo_district_boundary */
	public function geoDistrictBoundary(array $params = [], array $options = []): Result
	{
		return $this->call('geoDistrictBoundary', $params, $options);
	}

	/** POST /rest/geo_neighborhood */
	public function geoNeighborhood(array $params = [], array $options = []): Result
	{
		return $this->call('geoNeighborhood', $params, $options);
	}

	/** POST /rest/registry_realestate_search */
	public function registryRealestateSearch(array $params = [], array $options = []): Result
	{
		return $this->call('registryRealestateSearch', $params, $options);
	}

	/** POST /rest/registry_corporate_search */
	public function registryCorporateSearch(array $params = [], array $options = []): Result
	{
		return $this->call('registryCorporateSearch', $params, $options);
	}

	/** POST /rest/registry_realestate_jobs */
	public function createRegistryRealestateJob(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('createRegistryRealestateJob', $params, $options);
	}

	/** POST /rest/registry_corporate_jobs */
	public function createRegistryCorporateJob(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('createRegistryCorporateJob', $params, $options);
	}

	/** POST /rest/url_screenshot */
	public function screenshot(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('screenshot', $params, $options);
	}

	/** POST /rest/youtube_metadata */
	public function youtubeMetadata(array $params = [], array $options = []): Result
	{
		return $this->call('youtubeMetadata', $params, $options);
	}

	/** POST /rest/youtube_thumbnail */
	public function youtubeThumbnail(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('youtubeThumbnail', $params, $options);
	}

	/** POST /rest/youtube_subtitle_list */
	public function youtubeSubtitleList(array $params = [], array $options = []): Result
	{
		return $this->call('youtubeSubtitleList', $params, $options);
	}

	/** POST /rest/youtube_subtitle */
	public function youtubeSubtitle(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('youtubeSubtitle', $params, $options);
	}

	/** POST /rest/youtube_search */
	public function youtubeSearch(array $params = [], array $options = []): Result
	{
		return $this->call('youtubeSearch', $params, $options);
	}

	/** POST /rest/youtube_channel */
	public function youtubeChannel(array $params = [], array $options = []): Result
	{
		return $this->call('youtubeChannel', $params, $options);
	}

	/** POST /rest/youtube_playlist */
	public function youtubePlaylist(array $params = [], array $options = []): Result
	{
		return $this->call('youtubePlaylist', $params, $options);
	}

	/** POST /rest/youtube_hashtag */
	public function youtubeHashtag(array $params = [], array $options = []): Result
	{
		return $this->call('youtubeHashtag', $params, $options);
	}

	/** POST /rest/youtube_comments */
	public function youtubeComments(array $params = [], array $options = []): Result
	{
		return $this->call('youtubeComments', $params, $options);
	}

	/** POST /rest/tts/jobs */
	public function createTtsJob(array $params = [], array $options = []): Result
	{
		return $this->call('createTtsJob', $params, $options);
	}

	/** POST /rest/seedance/jobs */
	public function createVideoJob(array $params = [], array $options = []): Result
	{
		return $this->call('createVideoJob', $params, $options);
	}

	/** POST /rest/html_to_pdf */
	public function htmlToPdf(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('htmlToPdf', $params, $options);
	}

	/** POST /rest/document_create */
	public function documentCreate(array $params = [], array $options = []): Result
	{
		return $this->call('documentCreate', $params, $options);
	}

	/** POST /rest/document_list */
	public function documentList(array $params = [], array $options = []): Result
	{
		return $this->call('documentList', $params, $options);
	}

	/** POST /rest/document_get */
	public function documentGet(array $params = [], array $options = []): Result
	{
		return $this->call('documentGet', $params, $options);
	}

	/** POST /rest/document_update */
	public function documentUpdate(array $params = [], array $options = []): Result
	{
		return $this->call('documentUpdate', $params, $options);
	}

	/** POST /rest/document_delete */
	public function documentDelete(array $params = [], array $options = []): Result
	{
		return $this->call('documentDelete', $params, $options);
	}

	/** POST /rest/document_ai_write */
	public function documentAiWrite(array $params = [], array $options = []): Result
	{
		return $this->call('documentAiWrite', $params, $options);
	}

	/** POST /rest/document_quote */
	public function documentQuote(array $params = [], array $options = []): Result
	{
		return $this->call('documentQuote', $params, $options);
	}

	/** POST /rest/document_download */
	public function documentDownload(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('documentDownload', $params, $options);
	}

	/** POST /rest/document_quota */
	public function documentQuota(array $params = [], array $options = []): Result
	{
		return $this->call('documentQuota', $params, $options);
	}

	/** POST /rest/document_template */
	public function documentTemplate(array $params = [], array $options = []): Result
	{
		return $this->call('documentTemplate', $params, $options);
	}

	/** POST /rest/document_templates */
	public function documentTemplates(array $params = [], array $options = []): Result
	{
		return $this->call('documentTemplates', $params, $options);
	}

	/** POST /rest/document_assist */
	public function documentAssist(array $params = [], array $options = []): Result
	{
		return $this->call('documentAssist', $params, $options);
	}

	/** POST /rest/document_review */
	public function documentReview(array $params = [], array $options = []): Result
	{
		return $this->call('documentReview', $params, $options);
	}

	/** POST /rest/document_attachment_list */
	public function documentAttachmentList(array $params = [], array $options = []): Result
	{
		return $this->call('documentAttachmentList', $params, $options);
	}

	/** POST /rest/document_attachment_add */
	public function documentAttachmentAdd(array $params = [], array $options = []): Result
	{
		return $this->call('documentAttachmentAdd', $params, $options);
	}

	/** POST /rest/document_attachment_remove */
	public function documentAttachmentRemove(array $params = [], array $options = []): Result
	{
		return $this->call('documentAttachmentRemove', $params, $options);
	}

	/** POST /rest/document_download_bundle */
	public function documentDownloadBundle(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('documentDownloadBundle', $params, $options);
	}

	/** POST /rest/document_download_pdf */
	public function documentDownloadPdf(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('documentDownloadPdf', $params, $options);
	}

	/** POST /rest/document_workflow_quote */
	public function documentWorkflowQuote(array $params = [], array $options = []): Result
	{
		return $this->call('documentWorkflowQuote', $params, $options);
	}

	/** POST /rest/document_workflow_start */
	public function documentWorkflowStart(array $params = [], array $options = []): Result
	{
		return $this->call('documentWorkflowStart', $params, $options);
	}

	/** POST /rest/document_workflow_get */
	public function documentWorkflowGet(array $params = [], array $options = []): Result
	{
		return $this->call('documentWorkflowGet', $params, $options);
	}

	/** POST /rest/document_workflow_answer */
	public function documentWorkflowAnswer(array $params = [], array $options = []): Result
	{
		return $this->call('documentWorkflowAnswer', $params, $options);
	}

	/** POST /rest/document_workflow_apply */
	public function documentWorkflowApply(array $params = [], array $options = []): Result
	{
		return $this->call('documentWorkflowApply', $params, $options);
	}

	/** POST /rest/document_workflow_cancel */
	public function documentWorkflowCancel(array $params = [], array $options = []): Result
	{
		return $this->call('documentWorkflowCancel', $params, $options);
	}

	/** POST /rest/document_verify */
	public function documentVerify(array $params = [], array $options = []): Result
	{
		return $this->call('documentVerify', $params, $options);
	}

	/** POST /rest/document_finalize */
	public function documentFinalize(array $params = [], array $options = []): Result
	{
		return $this->call('documentFinalize', $params, $options);
	}

	/** POST /rest/form_document */
	public function formDocument(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('formDocument', $params, $options);
	}

	/** POST /rest/form_document_batch */
	public function formBundle(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('formBundle', $params, $options);
	}

	/** POST /rest/form_list */
	public function formList(array $params = [], array $options = []): Result
	{
		return $this->call('formList', $params, $options);
	}

	/** POST /rest/form_fields */
	public function formFields(array $params = [], array $options = []): Result
	{
		return $this->call('formFields', $params, $options);
	}

	/** POST /rest/form_preview */
	public function formPreview(array $params = [], array $options = []): Result
	{
		return $this->call('formPreview', $params, $options);
	}

	/** POST /rest/form_ai_fill */
	public function formAiFill(array $params = [], array $options = []): Result
	{
		return $this->call('formAiFill', $params, $options);
	}

	/** POST /rest/json_to_excel */
	public function jsonToExcel(array $params = [], array $options = []): BinaryResult
	{
		return $this->call('jsonToExcel', $params, $options);
	}

	/** POST /rest/llm/text_summary */
	public function summarize(array $params = [], array $options = []): Result
	{
		return $this->call('summarize', $params, $options);
	}

	/** POST /rest/llm/text_polish */
	public function polish(array $params = [], array $options = []): Result
	{
		return $this->call('polish', $params, $options);
	}

	/** POST /rest/image-generation/generate */
	public function generateImages(array $params = [], array $options = []): Result
	{
		return $this->call('generateImages', $params, $options);
	}

	/** POST /rest/req_employment */
	public function requestEmployment(array $params = [], array $options = []): Result
	{
		return $this->call('requestEmployment', $params, $options);
	}

	/** POST /rest/req_personal_income */
	public function requestPersonalIncome(array $params = [], array $options = []): Result
	{
		return $this->call('requestPersonalIncome', $params, $options);
	}

	/** POST /rest/req_nps_join_history */
	public function requestNpsJoinHistory(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsJoinHistory', $params, $options);
	}

	/** POST /rest/req_nps_deduction_cert */
	public function requestNpsDeductionCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsDeductionCert', $params, $options);
	}

	/** POST /rest/req_nps_career_history */
	public function requestNpsCareerHistory(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsCareerHistory', $params, $options);
	}

	/** POST /rest/req_nps_join_cert */
	public function requestNpsJoinCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsJoinCert', $params, $options);
	}

	/** POST /rest/req_nps_career_cert */
	public function requestNpsCareerCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsCareerCert', $params, $options);
	}

	/** POST /rest/req_nps_lump_sum_cert */
	public function requestNpsLumpSumCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsLumpSumCert', $params, $options);
	}

	/** POST /rest/req_nps_rehabilitation_cert */
	public function requestNpsRehabilitationCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsRehabilitationCert', $params, $options);
	}

	/** POST /rest/req_nps_pension_tax_cert */
	public function requestNpsPensionTaxCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsPensionTaxCert', $params, $options);
	}

	/** POST /rest/req_nps_pension_payment_cert */
	public function requestNpsPensionPaymentCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsPensionPaymentCert', $params, $options);
	}

	/** POST /rest/req_nps_member_cert */
	public function requestNpsMemberCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsMemberCert', $params, $options);
	}

	/** POST /rest/req_nps_paid_cert */
	public function requestNpsPaidCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsPaidCert', $params, $options);
	}

	/** POST /rest/req_nps_contribution_unpaid_cert */
	public function requestNpsContributionUnpaidCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsContributionUnpaidCert', $params, $options);
	}

	/** POST /rest/req_driving_license */
	public function requestDrivingLicense(array $params = [], array $options = []): Result
	{
		return $this->call('requestDrivingLicense', $params, $options);
	}

	/** POST /rest/req_health_checkup */
	public function requestHealthCheckup(array $params = [], array $options = []): Result
	{
		return $this->call('requestHealthCheckup', $params, $options);
	}

	/** POST /rest/req_cash_receipt_deduction */
	public function requestCashReceiptDeduction(array $params = [], array $options = []): Result
	{
		return $this->call('requestCashReceiptDeduction', $params, $options);
	}

	/** POST /rest/req_tax_return_history */
	public function requestTaxReturnHistory(array $params = [], array $options = []): Result
	{
		return $this->call('requestTaxReturnHistory', $params, $options);
	}

	/** POST /rest/req_income_amount_cert */
	public function requestIncomeAmountCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestIncomeAmountCert', $params, $options);
	}

	/** POST /rest/req_pension_credit_cert */
	public function requestPensionCreditCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestPensionCreditCert', $params, $options);
	}

	/** POST /rest/req_fact_cert */
	public function requestFactCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestFactCert', $params, $options);
	}

	/** POST /rest/req_tax_clearance_cert */
	public function requestTaxClearanceCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestTaxClearanceCert', $params, $options);
	}

	/** POST /rest/req_income_cert_bundle */
	public function requestIncomeCertBundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestIncomeCertBundle', $params, $options);
	}

	/** POST /rest/req_business_cert_bundle */
	public function requestBusinessCertBundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestBusinessCertBundle', $params, $options);
	}

	/** POST /rest/req_business_registration_cert */
	public function requestBusinessRegistrationCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestBusinessRegistrationCert', $params, $options);
	}

	/** POST /rest/req_vat_tax_base_cert */
	public function requestVatTaxBaseCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestVatTaxBaseCert', $params, $options);
	}

	/** POST /rest/req_financial_statement_cert */
	public function requestFinancialStatementCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestFinancialStatementCert', $params, $options);
	}

	/** POST /rest/req_closure_cert */
	public function requestClosureCert(array $params = [], array $options = []): Result
	{
		return $this->call('requestClosureCert', $params, $options);
	}

	/** POST /rest/req_resident_registration */
	public function requestResidentRegistration(array $params = [], array $options = []): Result
	{
		return $this->call('requestResidentRegistration', $params, $options);
	}

	/** POST /rest/req_resident_registration_cho */
	public function requestResidentRegistrationCho(array $params = [], array $options = []): Result
	{
		return $this->call('requestResidentRegistrationCho', $params, $options);
	}

	/** POST /rest/req_gov24_bundle */
	public function requestGov24Bundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestGov24Bundle', $params, $options);
	}

	/** POST /rest/req_vehicle_register_doc */
	public function requestVehicleRegisterDoc(array $params = [], array $options = []): Result
	{
		return $this->call('requestVehicleRegisterDoc', $params, $options);
	}

	/** POST /rest/req_nps_bundle */
	public function requestNpsBundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestNpsBundle', $params, $options);
	}

	/** POST /rest/req_hometax_bundle */
	public function requestHometaxBundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestHometaxBundle', $params, $options);
	}

	/** POST /rest/req_hometax_biz_bundle */
	public function requestHometaxBizBundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestHometaxBizBundle', $params, $options);
	}

	/** POST /rest/req_efine_license_info */
	public function requestEfineLicenseInfo(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineLicenseInfo', $params, $options);
	}

	/** POST /rest/req_efine_penalty_points */
	public function requestEfinePenaltyPoints(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfinePenaltyPoints', $params, $options);
	}

	/** POST /rest/req_efine_license_suspension */
	public function requestEfineLicenseSuspension(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineLicenseSuspension', $params, $options);
	}

	/** POST /rest/req_efine_license_incapacity */
	public function requestEfineLicenseIncapacity(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineLicenseIncapacity', $params, $options);
	}

	/** POST /rest/req_efine_international_license */
	public function requestEfineInternationalLicense(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineInternationalLicense', $params, $options);
	}

	/** POST /rest/req_efine_muin_list */
	public function requestEfineMuinList(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineMuinList', $params, $options);
	}

	/** POST /rest/req_efine_fine_unpaid */
	public function requestEfineFineUnpaid(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineFineUnpaid', $params, $options);
	}

	/** POST /rest/req_efine_fine_paid */
	public function requestEfineFinePaid(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineFinePaid', $params, $options);
	}

	/** POST /rest/req_efine_penalty_unpaid */
	public function requestEfinePenaltyUnpaid(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfinePenaltyUnpaid', $params, $options);
	}

	/** POST /rest/req_efine_penalty_paid */
	public function requestEfinePenaltyPaid(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfinePenaltyPaid', $params, $options);
	}

	/** POST /rest/req_efine_violation_check */
	public function requestEfineViolationCheck(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineViolationCheck', $params, $options);
	}

	/** POST /rest/req_efine_accident_confirm */
	public function requestEfineAccidentConfirm(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineAccidentConfirm', $params, $options);
	}

	/** POST /rest/req_efine_bundle */
	public function requestEfineBundle(array $params = [], array $options = []): Result
	{
		return $this->call('requestEfineBundle', $params, $options);
	}

	/** POST /rest/req_employment_insurance_burden */
	public function requestEmploymentInsuranceBurden(array $params = [], array $options = []): Result
	{
		return $this->call('requestEmploymentInsuranceBurden', $params, $options);
	}

	/** POST /rest/req_gwangju_water_bill */
	public function requestGwangjuWaterBill(array $params = [], array $options = []): Result
	{
		return $this->call('requestGwangjuWaterBill', $params, $options);
	}

	/** POST /rest/req_tech_cert_verify */
	public function requestTechCertVerify(array $params = [], array $options = []): Result
	{
		return $this->call('requestTechCertVerify', $params, $options);
	}

	/** POST /rest/req_social_insurance_workplace */
	public function requestSocialInsuranceWorkplace(array $params = [], array $options = []): Result
	{
		return $this->call('requestSocialInsuranceWorkplace', $params, $options);
	}

	/** POST /rest/req_nhis_premium_status */
	public function requestNhisPremiumStatus(array $params = [], array $options = []): Result
	{
		return $this->call('requestNhisPremiumStatus', $params, $options);
	}

	/** POST /rest/req_accident_free_7y */
	public function requestAccidentFree7y(array $params = [], array $options = []): Result
	{
		return $this->call('requestAccidentFree7y', $params, $options);
	}

	/** POST /rest/req_franchise_sales_total */
	public function requestFranchiseSalesTotal(array $params = [], array $options = []): Result
	{
		return $this->call('requestFranchiseSalesTotal', $params, $options);
	}

	/** POST /rest/req_biz_purchase_total */
	public function requestBizPurchaseTotal(array $params = [], array $options = []): Result
	{
		return $this->call('requestBizPurchaseTotal', $params, $options);
	}

	/** POST /rest/req_consumer_usage_total */
	public function requestConsumerUsageTotal(array $params = [], array $options = []): Result
	{
		return $this->call('requestConsumerUsageTotal', $params, $options);
	}

	/** POST /rest/req_standard_pay_history */
	public function requestStandardPayHistory(array $params = [], array $options = []): Result
	{
		return $this->call('requestStandardPayHistory', $params, $options);
	}

	/** POST /rest/req_passport_status */
	public function requestPassportStatus(array $params = [], array $options = []): Result
	{
		return $this->call('requestPassportStatus', $params, $options);
	}

	/** POST /rest/req_passport_history */
	public function requestPassportHistory(array $params = [], array $options = []): Result
	{
		return $this->call('requestPassportHistory', $params, $options);
	}

	/** POST /rest/web_scrape */
	public function webScrape(array $params = [], array $options = []): Result
	{
		return $this->call('webScrape', $params, $options);
	}

	/** POST /rest/web_reader */
	public function webReader(array $params = [], array $options = []): Result
	{
		return $this->call('webReader', $params, $options);
	}

	/** POST /rest/web_map */
	public function webMap(array $params = [], array $options = []): Result
	{
		return $this->call('webMap', $params, $options);
	}

	/** POST /rest/web_links */
	public function webLinks(array $params = [], array $options = []): Result
	{
		return $this->call('webLinks', $params, $options);
	}

	/** POST /rest/web_metadata */
	public function webMetadata(array $params = [], array $options = []): Result
	{
		return $this->call('webMetadata', $params, $options);
	}

	/** POST /rest/web_sitemap */
	public function webSitemap(array $params = [], array $options = []): Result
	{
		return $this->call('webSitemap', $params, $options);
	}

	/** POST /rest/web_parse_pdf */
	public function webParsePdf(array $params = [], array $options = []): Result
	{
		return $this->call('webParsePdf', $params, $options);
	}

	/** POST /rest/web_diff */
	public function webDiff(array $params = [], array $options = []): Result
	{
		return $this->call('webDiff', $params, $options);
	}

	/** POST /rest/web_extract */
	public function webExtract(array $params = [], array $options = []): Result
	{
		return $this->call('webExtract', $params, $options);
	}

	/** POST /rest/web_site_search */
	public function webSiteSearch(array $params = [], array $options = []): Result
	{
		return $this->call('webSiteSearch', $params, $options);
	}

	/** POST /rest/web_search */
	public function webSearch(array $params = [], array $options = []): Result
	{
		return $this->call('webSearch', $params, $options);
	}

	/** POST /rest/web_crawl */
	public function webCrawl(array $params = [], array $options = []): Result
	{
		return $this->call('webCrawl', $params, $options);
	}

	/** POST /rest/web_batch_scrape */
	public function webBatchScrape(array $params = [], array $options = []): Result
	{
		return $this->call('webBatchScrape', $params, $options);
	}

	/** POST /rest/price_watch */
	public function priceWatch(array $params = [], array $options = []): Result
	{
		return $this->call('priceWatch', $params, $options);
	}

	/** POST /rest/subsidy_program */
	public function subsidyProgram(array $params = [], array $options = []): Result
	{
		return $this->call('subsidyProgram', $params, $options);
	}

	/** POST /rest/company_news */
	public function companyNews(array $params = [], array $options = []): Result
	{
		return $this->call('companyNews', $params, $options);
	}

	/** POST /rest/realestate_news */
	public function realestateNews(array $params = [], array $options = []): Result
	{
		return $this->call('realestateNews', $params, $options);
	}

	/** GET /rest/web_jobs/status */
	public function getWebJob(array $params = [], array $options = []): Result
	{
		return $this->call('getWebJob', $params, $options);
	}

	/** POST /rest/web_llmstxt */
	public function webLlmstxt(array $params = [], array $options = []): Result
	{
		return $this->call('webLlmstxt', $params, $options);
	}

	/** POST /rest/web_research */
	public function webResearch(array $params = [], array $options = []): Result
	{
		return $this->call('webResearch', $params, $options);
	}

	/** POST /rest/v1/scrape */
	public function firecrawlScrape(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlScrape', $params, $options);
	}

	/** POST /rest/v1/map */
	public function firecrawlMap(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlMap', $params, $options);
	}

	/** POST /rest/v1/crawl */
	public function firecrawlCrawl(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlCrawl', $params, $options);
	}

	/** POST /rest/v1/search */
	public function firecrawlSearch(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlSearch', $params, $options);
	}

	/** POST /rest/v1/batch/scrape */
	public function firecrawlBatchScrape(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlBatchScrape', $params, $options);
	}

	/** POST /rest/v1/extract */
	public function firecrawlExtract(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlExtract', $params, $options);
	}

	/** GET /rest/jina/search */
	public function jinaSearch(array $params = [], array $options = []): Result
	{
		return $this->call('jinaSearch', $params, $options);
	}

	/** POST /rest/v2/llmstxt */
	public function firecrawlLlmstxt(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlLlmstxt', $params, $options);
	}

	/** POST /rest/v2/deep-research */
	public function firecrawlDeepResearch(array $params = [], array $options = []): Result
	{
		return $this->call('firecrawlDeepResearch', $params, $options);
	}

	/** POST /rest/r */
	public function jinaReaderPost(array $params = [], array $options = []): Result
	{
		return $this->call('jinaReaderPost', $params, $options);
	}

	/** POST /rest/deepsearch/v1/chat/completions */
	public function jinaDeepSearch(array $params = [], array $options = []): Result
	{
		return $this->call('jinaDeepSearch', $params, $options);
	}
}
