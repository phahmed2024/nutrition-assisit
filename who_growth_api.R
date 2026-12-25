library(plumber)
library(anthro)
library(anthroplus)

#* Calculate WHO growth z-scores
#* @param sex 1 = male, 2 = female
#* @param age_in_months Age in months
#* @param height_in_cm Height in cm
#* @param weight_in_kg Weight in kg
#* @param oedema n = no, y = yes
#* @post /growth
function(sex, age_in_months, height_in_cm, weight_in_kg, oedema = "n") {

  sex <- as.numeric(sex)
  age <- as.numeric(age_in_months)
  height <- as.numeric(height_in_cm)
  weight <- as.numeric(weight_in_kg)

  if (length(sex) != 1 || is.na(sex) || !sex %in% c(1, 2)) {
    stop("sex must be 1 (male) or 2 (female)")
  }

  if (any(!is.finite(c(age, height, weight))) ||
      age < 0 || height <= 0 || weight <= 0) {
    stop("Invalid age, height, or weight")
  }

  if (age < 60) {

    measure <- if (age < 24) "l" else "h"

    result <- anthro_zscores(
      sex = sex,
      age = age,
      is_age_in_month = TRUE,
      weight = weight,
      lenhei = height,
      measure = measure,
      oedema = oedema
    )

    return(list(
      age_in_months = age,
      sex = sex,
      bmi = result$cbmi,
      height_for_age_zscore = result$zlen,
      weight_for_age_zscore = result$zwei,
      bmi_for_age_zscore = result$zbmi,
      height_flag = result$flen,
      weight_flag = result$fwei,
      bmi_flag = result$fbmi
    ))

  } else {

    result <- anthroplus_zscores(
      sex = sex,
      age_in_months = age,
      height_in_cm = height,
      weight_in_kg = weight,
      oedema = oedema
    )

    return(list(
      age_in_months = age,
      sex = sex,
      bmi = result$cbmi,
      height_for_age_zscore = result$zhfa,
      weight_for_age_zscore = result$zwfa,
      bmi_for_age_zscore = result$zbfa,
      height_flag = result$fhfa,
      weight_flag = result$fwfa,
      bmi_flag = result$fbfa
    ))
  }
}